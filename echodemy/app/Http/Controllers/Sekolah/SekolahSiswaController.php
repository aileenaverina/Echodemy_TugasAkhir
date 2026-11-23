<?php

namespace App\Http\Controllers\Sekolah;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Mail\SiswaAccountCreatedMail;
use App\Models\DetailUser;
use App\Models\Kelas;
use App\Models\Log;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SekolahSiswaController extends Controller
{
    public function index(Request $request)
    {
        $sekolahId = auth()->user()->sekolah_id;
        $search = $request->input('search');

        $query = User::where('sekolah_id', $sekolahId)
            ->where('role', UserRole::Siswa)
            ->with(['detailUser', 'kelas']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('detailUser', fn($q2) => $q2->where('nis', 'like', "%{$search}%"));
            });
        }

        $siswaList = $query->latest()->paginate(10)->withQueryString();
        $kelasList = Kelas::where('sekolah_id', $sekolahId)->where('status', 'aktif')->orderBy('nama')->get();

        return view('sekolah.siswa.index', compact('siswaList', 'search', 'kelasList'));
    }

    public function show(User $siswa)
    {
        $this->authorizeSiswa($siswa);

        return response()->json([
            'nama_lengkap' => $siswa->nama_lengkap,
            'email' => $siswa->email,
            'nis' => $siswa->detailUser?->nis,
            'kelas_id' => $siswa->kelas->first()?->id,
            'status' => $siswa->detailUser?->status ?? 'aktif',
            'nama_ortu' => $siswa->detailUser?->nama_ortu,
            'nomor_telepon_ortu_wali' => $siswa->detailUser?->nomor_telepon_ortu_wali,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'nis' => ['required', 'string', 'max:45'],
            'kelas_id' => ['required', Rule::exists('kelass', 'id')
                ->where('sekolah_id', auth()->user()->sekolah_id)
                ->whereNull('deleted_at')],
            'tahun_masuk' => ['required', 'digits:4'],
            'nama_ortu' => ['nullable', 'string', 'max:45'],
            'nomor_telepon_ortu_wali' => ['nullable', 'string', 'max:45'],
        ]);

        $sekolah = auth()->user()->sekolah;
        $tahunPendek = substr($validated['tahun_masuk'], -2);
        $passwordSiswa = Str::password(10);
        $passwordOrtu = Str::password(10);

        [$siswa, $ortu] = DB::transaction(function () use ($validated, $sekolah, $tahunPendek, $passwordSiswa, $passwordOrtu) {
            $nomorUrut = User::withTrashed()
                ->where('sekolah_id', $sekolah->id)
                ->where('role', UserRole::Siswa)
                ->where('kode_user', 'like', 'S' . $sekolah->singkatan . $tahunPendek . '%')
                ->count() + 1;

            $suffix = $sekolah->singkatan . $tahunPendek . str_pad($nomorUrut, 4, '0', STR_PAD_LEFT);

            $detailSiswa = DetailUser::create([
                'nis' => $validated['nis'],
                'nama_ortu' => $validated['nama_ortu'] ?? null,
                'nomor_telepon_ortu_wali' => $validated['nomor_telepon_ortu_wali'] ?? null,
                'status' => 'aktif',
            ]);

            $siswa = User::create([
                'role' => UserRole::Siswa,
                'nama_lengkap' => $validated['nama_lengkap'],
                'kode_user' => 'S' . $suffix,
                'email' => $validated['email'],
                'password' => Hash::make($passwordSiswa),
                'sekolah_id' => $sekolah->id,
                'detail_user_id' => $detailSiswa->id,
            ]);

            $siswa->kelas()->attach($validated['kelas_id']);

            $ortu = User::create([
                'role' => UserRole::OrangTua,
                'nama_lengkap' => $validated['nama_ortu'] ?? null,
                'kode_user' => 'P' . $suffix,
                'email' => null,
                'password' => Hash::make($passwordOrtu),
                'sekolah_id' => $sekolah->id,
            ]);

            Log::create([
                'deskripsi' => "Menambah siswa {$validated['nama_lengkap']}",
                'user_id'   => auth()->id(),
                'sekolah_id' => auth()->user()->sekolah_id,
            ]);

            return [$siswa, $ortu];
        });

        try {
            Mail::to($siswa->email)->send(new SiswaAccountCreatedMail($siswa, $passwordSiswa, $ortu, $passwordOrtu));
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', "Akun siswa {$siswa->nama_lengkap} dan orang tua dibuat, tetapi email gagal terkirim. Hubungi siswa secara langsung.");
        }

        return back()->with('success', 'Akun siswa dan orang tua berhasil dibuat dan email terkirim.');
    }

    public function update(Request $request, User $siswa): RedirectResponse
    {
        $this->authorizeSiswa($siswa);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($siswa->id)],
            'nis' => ['required', 'string', 'max:45'],
            'kelas_id' => ['required', Rule::exists('kelass', 'id')
                ->where('sekolah_id', auth()->user()->sekolah_id)
                ->whereNull('deleted_at')],
            'status' => ['required', 'in:aktif,nonaktif,lulus,keluar'],
            'nama_ortu' => ['nullable', 'string', 'max:45'],
            'nomor_telepon_ortu_wali' => ['nullable', 'string', 'max:45'],
        ]);

        $emailBerubah = $siswa->email !== $validated['email'];
        $passwordSiswa = $passwordOrtu = $ortu = null;

        if ($emailBerubah) {
            $ortu = $this->findOrtu($siswa);
            abort_unless($ortu, 404, 'Akun orang tua tidak ditemukan.');

            $passwordSiswa = Str::password(10);
            $passwordOrtu = Str::password(10);
        }

        DB::transaction(function () use ($siswa, $validated, $emailBerubah, $ortu, $passwordSiswa, $passwordOrtu) {
            $siswa->update([
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'],
            ]);

            $siswa->detailUser?->update([
                'nis' => $validated['nis'],
                'status' => $validated['status'],
                'nama_ortu' => $validated['nama_ortu'] ?? null,
                'nomor_telepon_ortu_wali' => $validated['nomor_telepon_ortu_wali'] ?? null,
            ]);

            $siswa->kelas()->sync([$validated['kelas_id']]);

            if ($emailBerubah) {
                $siswa->update(['password' => Hash::make($passwordSiswa)]);
                $ortu->update(['password' => Hash::make($passwordOrtu)]);
            }
        });

        Log::create([
            'deskripsi' => "Mengedit data siswa {$siswa->nama_lengkap}",
            'user_id'   => auth()->id(),
            'sekolah_id' => auth()->user()->sekolah_id,
        ]);

        if ($emailBerubah) {
            try {
                Mail::to($siswa->email)->send(new SiswaAccountCreatedMail($siswa, $passwordSiswa, $ortu, $passwordOrtu, 'email'));
            } catch (\Throwable $e) {
                report($e);

                return back()->with('error', "Data {$siswa->nama_lengkap} diperbarui dan password direset, tetapi email gagal terkirim. Ubah email sekali lagi atau reset password ortu dari tombol Akun Ortu.");
            }

            return back()->with('success', 'Data siswa diperbarui. Password baru siswa dan orang tua dikirim ke email baru.');
        }

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(User $siswa): RedirectResponse
    {
        $this->authorizeSiswa($siswa);

        DB::transaction(function () use ($siswa) {
            $this->findOrtu($siswa)?->delete();
            $siswa->delete();
        });

        Log::create([
            'deskripsi' => "Menghapus siswa {$siswa->nama_lengkap}",
            'user_id'   => auth()->id(),
            'sekolah_id' => auth()->user()->sekolah_id,
        ]);

        return back()->with('success', "Akun siswa {$siswa->nama_lengkap} berhasil dihapus.");
    }

    public function showOrtu(User $siswa): JsonResponse
    {
        $this->authorizeSiswa($siswa);

        $ortu = $this->findOrtu($siswa);

        return response()->json([
            'nama_ortu' => $siswa->detailUser?->nama_ortu ?? '-',
            'kode_user' => $ortu?->kode_user ?? '-',
            'nomor_telepon' => $siswa->detailUser?->nomor_telepon_ortu_wali,
        ]);
    }

    public function resetOrtuPassword(User $siswa): JsonResponse
    {
        $this->authorizeSiswa($siswa);

        $ortu = $this->findOrtu($siswa);
        abort_unless($ortu, 404, 'Akun orang tua tidak ditemukan.');

        $plainPassword = Str::password(10);
        $ortu->update(['password' => Hash::make($plainPassword)]);

        Log::create([
            'deskripsi' => "Mereset password akun orang tua dari siswa {$siswa->nama_lengkap}",
            'user_id' => auth()->id(),
            'sekolah_id' => auth()->user()->sekolah_id,
        ]);
        
        try {
            Mail::to($siswa->email)->send(new SiswaAccountCreatedMail($siswa, null, $ortu, $plainPassword, 'reset'));
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Password diubah, tetapi email gagal terkirim. Coba reset lagi.',
            ], 500);
        }


        return response()->json(['message' => "Password baru akun orang tua dikirim ke {$siswa->email}."]);
    }

    protected function findOrtu(User $siswa): ?User
    {
        $suffix = substr($siswa->kode_user, 1);

        return User::where('sekolah_id', $siswa->sekolah_id)
            ->where('role', UserRole::OrangTua)
            ->where('kode_user', 'P' . $suffix)
            ->first();
    }

    protected function authorizeSiswa(User $siswa): void
    {
        abort_unless($siswa->sekolah_id === auth()->user()->sekolah_id && $siswa->role === UserRole::Siswa, 403);
    }
}

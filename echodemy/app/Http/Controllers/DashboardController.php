<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Log;
use App\Models\MataPelajaran;
use App\Models\Sekolah;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        return match (auth()->user()->role?->value) {
            'admin' => $this->admin(),
            'sekolah' => $this->sekolah(),
            'guru' => redirect()->route('guru.kelas.index'),
            'siswa' => $this->siswa(),
            'orang_tua' => redirect()->route('ortu.nilai.index'),
            default => view('dashboard'),
        };
    }

    protected function admin(): View
    {
        $stats = [
            'sekolah_terverifikasi' => Sekolah::where('status', Sekolah::STATUS_VERIFIED)->count(),
            'menunggu_verifikasi' => Sekolah::where('status', Sekolah::STATUS_PENDING)->count(),
            'mata_pelajaran' => MataPelajaran::count(),
            'total_pengguna' => User::count(),
        ];

        $permintaanRegistrasi = Sekolah::latest()->take(4)->get();

        $logAktivitas = Log::with('user')
            ->whereHas('user', fn($q) => $q->whereIn('role', ['admin', 'sekolah']))
            ->latest()->take(4)->get();

        return view('admin.dashboard', compact('stats', 'permintaanRegistrasi', 'logAktivitas'));
    }

    protected function sekolah(): View
    {
        $sekolahId = auth()->user()->sekolah_id;

        $stats = [
            'kelas_aktif' => Kelas::where('sekolah_id', $sekolahId)->where('status', 'aktif')->count(),
            'guru_terdaftar' => User::where('sekolah_id', $sekolahId)->where('role', 'guru')->count(),
            'siswa_aktif' => User::where('sekolah_id', $sekolahId)->where('role', 'siswa')->count(),
            'mata_pelajaran' => MataPelajaran::whereHas('penugasanKelas.kelas', function ($q) use ($sekolahId) {
                $q->where('sekolah_id', $sekolahId);
            })->distinct()->count(),
        ];

        $daftarKelas = Kelas::where('sekolah_id', $sekolahId)
            ->with('waliKelas')
            ->withCount('users as jumlah_siswa')
            ->latest()
            ->take(4)
            ->get();

        $logAktivitas = Log::where('sekolah_id', $sekolahId)
            ->whereHas('user', function ($q) {
                $q->whereIn('role', ['guru', 'siswa']);
            })
            ->with('user')
            ->latest()
            ->take(4)
            ->get();

        return view('sekolah.dashboard', compact('stats', 'daftarKelas', 'logAktivitas'));
    }

    protected function siswa(): View
    {
        $siswa = auth()->user();
        $kelas = $siswa->kelas()->where('status', 'aktif')->first();

        $mataPelajaranKelasList = collect();
        $jumlahSiswaKelas = 0;
        $waliKelas = null;

        if ($kelas) {
            $jumlahSiswaKelas = $kelas->siswa()->count();
            $waliKelas = $kelas->waliKelas->first();

            $mataPelajaranKelasList = $kelas->penugasanMataPelajaran()
                ->with(['mataPelajaran', 'bahanAjars.materis'])
                ->get()
                ->map(function ($mpk) use ($siswa) {
                    $materis = $mpk->bahanAjars->where('is_lock', false)
                        ->flatMap->materis->where('is_lock', false);
                    $totalMateri = $materis->count();
                    $materiSelesai = DB::table('progres_materi')
                        ->where('user_id', $siswa->id)
                        ->where('is_done', true)
                        ->whereIn('materi_id', $materis->pluck('id'))
                        ->count();

                    return (object) [
                        'mpk_id' => $mpk->id,
                        'mata_pelajaran' => $mpk->mataPelajaran,
                        'total_materi' => $totalMateri,
                        'materi_selesai' => $materiSelesai,
                        'persen' => $totalMateri > 0 ? round(($materiSelesai / $totalMateri) * 100) : 0,
                    ];
                });
        }

        return view('siswa.dashboard', compact('kelas', 'jumlahSiswaKelas', 'waliKelas', 'mataPelajaranKelasList'));
    }
}

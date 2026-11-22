<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class GuruKelasController extends Controller
{
    public function index(Request $request)
    {
        $guru = auth()->user();
        $filter = $request->input('filter', 'aktif');

        $items = $guru->mataPelajaranKelasDiajar()
            ->with(['kelas' => function ($q) use ($filter) {
                $q->where('status', $filter)->withCount('siswa as jumlah_siswa');
            }, 'mataPelajaran'])
            ->get()
            ->filter(fn($mpk) => $mpk->kelas !== null)
            ->values();

        return view('guru.kelas.index', compact('items', 'filter'));
    }

    public function wali(Request $request)
    {
        $filter = $request->input('filter', 'aktif');

        $kelasList = auth()->user()->kelas()
            ->where('status', $filter)
            ->withCount('siswa as jumlah_siswa')
            ->get();

        return view('guru.kelas.wali', compact('kelasList', 'filter'));
    }
    public function show(Kelas $kelas)
    {
        $guru = auth()->user();
        $isWali = $kelas->waliKelas->pluck('id')->contains($guru->id);

        abort_unless($isWali, 403);

        $waliKelas = $kelas->waliKelas->first();
        $mataPelajaranKelas = $kelas->penugasanMataPelajaran()->with(['mataPelajaran', 'gurus'])->get();
        $jumlahSiswa = $kelas->siswa()->count();

        return view('guru.kelas.show', compact('kelas', 'waliKelas', 'mataPelajaranKelas', 'isWali', 'jumlahSiswa'));
    }
}

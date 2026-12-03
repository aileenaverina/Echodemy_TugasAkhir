<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Services\FlashcardService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class SiswaFlashcardController extends Controller
{
    public function generate(Materi $materi, FlashcardService $service): JsonResponse
    {
        $bahanAjar = $materi->bahanAjar;
        $isAnggota = $bahanAjar->mataPelajaranKelas->kelas->siswa->pluck('id')->contains(auth()->id());
        abort_unless($isAnggota && ! $materi->is_lock && ! $bahanAjar->is_lock, 403);

        set_time_limit(90);

        try {
            return response()->json(['kartu' => $service->buat($materi)]);
        } catch (ConnectionException $e) {
            return response()->json(['message' => 'Tidak bisa terhubung ke layanan AI, coba lagi.'], 503);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}

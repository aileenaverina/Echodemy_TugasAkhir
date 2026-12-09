<?php

namespace App\Services;

use App\Models\Materi;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class FlashcardService
{
    public function buat(Materi $materi): array
    {
        $key = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (! $key) {
            throw new RuntimeException('API key Gemini belum diatur.');
        }

        $prompt = 'Buat 8 sampai 12 flashcard berbahasa Indonesia untuk membantu siswa menghafal. '
            . 'Campur secara acak antara bentuk istilah-definisi dan pertanyaan-jawaban. '
            . 'Gunakan HANYA informasi dari materi yang diberikan, jangan menambah fakta lain. '
            . 'Sisi depan singkat, sisi belakang maksimal 2 kalimat. Tulis teks biasa tanpa markdown.';

        $response = Http::withHeaders(['x-goog-api-key' => $key])
            ->timeout(60)
            ->retry(3, 1500, function ($e) {
                return $e instanceof \Illuminate\Http\Client\ConnectionException
                    || ($e instanceof \Illuminate\Http\Client\RequestException && $e->response->status() === 503);
            }, throw: false)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'contents' => [[
                    'parts' => [$this->isiMateri($materi), ['text' => $prompt]],
                ]],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'responseJsonSchema' => [
                        'type' => 'object',
                        'properties' => [
                            'kartu' => [
                                'type' => 'array',
                                'items' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'depan' => ['type' => 'string'],
                                        'belakang' => ['type' => 'string'],
                                    ],
                                    'required' => ['depan', 'belakang'],
                                ],
                            ],
                        ],
                        'required' => ['kartu'],
                    ],
                ],
            ]);

        if ($response->failed()) {
            Log::warning('Gemini gagal', ['status' => $response->status(), 'body' => $response->body()]);

            throw new RuntimeException(match ($response->status()) {
                429 => 'Kuota AI sedang habis, coba lagi nanti.',
                503 => 'Layanan AI sedang sibuk, coba lagi sebentar lagi.',
                default => 'Layanan AI sedang bermasalah, coba lagi.',
            });
        }

        $teks = collect($response->json('candidates.0.content.parts', []))->pluck('text')->join('');

        $kartu = collect(json_decode($teks, true)['kartu'] ?? [])
            ->filter(fn($k) => ! empty($k['depan']) && ! empty($k['belakang']))
            ->values()
            ->all();

        if (! $kartu) {
            throw new RuntimeException('Flashcard tidak berhasil dibuat dari materi ini.');
        }

        return $kartu;
    }

    protected function isiMateri(Materi $materi): array
    {
        if ($materi->tipe === 'teks' && trim((string) $materi->konten) !== '') {
            return ['text' => "MATERI: {$materi->nama}\n\n{$materi->konten}"];
        }

        $disk = Storage::disk('public');

        if (
            $materi->tipe === 'file' && $materi->file
            && strtolower(pathinfo($materi->file, PATHINFO_EXTENSION)) === 'pdf'
            && $disk->exists($materi->file)
        ) {
            if ($disk->size($materi->file) > 10 * 1024 * 1024) {
                throw new RuntimeException('PDF terlalu besar untuk dibuatkan flashcard (maksimal 10 MB).');
            }

            return ['inline_data' => [
                'mime_type' => 'application/pdf',
                'data' => base64_encode($disk->get($materi->file)),
            ]];
        }

        throw new RuntimeException('Materi ini tidak mendukung flashcard.');
    }
}

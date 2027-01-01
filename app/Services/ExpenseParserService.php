<?php

namespace App\Services;

use App\Ai\Agents\ExpenseParserAgent;
use App\Enums\KategoriPengeluaran;
use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Laravel\Ai\Messages\Message;
use RuntimeException;

class ExpenseParserService
{
    private const MAX_ATTEMPTS = 2;

    public function __construct(private ExpenseOutputValidator $validator) {}

    /**
     * Mengonversi ekspresi nominal bahasa gaul Indonesia menjadi angka bulat Rupiah.
     */
    public static function parseNominalSlang(string $raw): ?int
    {
        $clean = mb_strtolower(trim($raw));
        $clean = preg_replace('/^rp\.?\s*/i', '', $clean);
        $clean = trim((string) $clean);

        $kamus = [
            'gopek' => 500,
            'seceng' => 1000,
            'goceng' => 5000,
            'ceban' => 10000,
            'noban' => 20000,
            'gocap' => 50000,
            'cepek' => 100000,
            'sejuta' => 1000000,
        ];

        if (isset($kamus[$clean])) {
            return $kamus[$clean];
        }

        if (preg_match('/^(\d+(?:[.,]\d+)?)\s*(jt|juta)$/i', $clean, $m)) {
            $angka = (float) str_replace(',', '.', $m[1]);
            $hasil = (int) round($angka * 1000000);

            return $hasil > 0 ? $hasil : null;
        }

        if (preg_match('/^(\d+(?:[.,]\d+)?)\s*(rb|ribu|k)$/i', $clean, $m)) {
            $angka = (float) str_replace(',', '.', $m[1]);
            $hasil = (int) round($angka * 1000);

            return $hasil > 0 ? $hasil : null;
        }

        $digitsOnly = str_replace(['.', ','], '', $clean);
        if ($digitsOnly !== '' && ctype_digit($digitsOnly)) {
            $val = (int) $digitsOnly;

            return $val > 0 ? $val : null;
        }

        return null;
    }

    /**
     * @param  list<string>  $dompetNames
     * @param  array{mime_type: string, data: string}|null  $image
     * @return array{transaksi: array, perlu_konfirmasi: bool, catatan: ?string}
     *
     * @throws RuntimeException
     * @throws Exception
     */
    public function parse(
        string $pesan,
        array $dompetNames = ['Tunai', 'Rekening Bank'],
        ?string $today = null,
        ?array $image = null,
    ): array {
        $apiKey = config('ai.providers.gemini.key') ?: env('GEMINI_API_KEY');
        if (! $apiKey) {
            throw new Exception('GEMINI_API_KEY kosong atau belum terbaca di .env.');
        }

        $hariIni = $today ?: now('Asia/Jakarta')->toDateString();
        $agent = new ExpenseParserAgent($dompetNames, $hariIni);
        $systemInstruction = (string) $agent->instructions();

        $userParts = [];
        if ($image !== null) {
            $userParts[] = [
                'inlineData' => [
                    'mimeType' => $image['mime_type'],
                    'data' => $image['data'],
                ],
            ];
        }

        $teksPrompt = trim($pesan) !== ''
            ? trim($pesan)
            : 'Baca dan ekstrak semua transaksi keuangan yang ada pada gambar struk/nota ini.';
        $userParts[] = ['text' => $teksPrompt];

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $systemInstruction]],
            ],
            'contents' => array_merge(
                $this->fewShotContents($agent),
                [['role' => 'user', 'parts' => $userParts]]
            ),
            'generationConfig' => [
                'temperature' => 0.1,
                'responseMimeType' => 'application/json',
                'responseSchema' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'transaksi' => [
                            'type' => 'ARRAY',
                            'items' => [
                                'type' => 'OBJECT',
                                'properties' => [
                                    'tipe' => [
                                        'type' => 'STRING',
                                        'enum' => ['masuk', 'keluar', 'transfer'],
                                    ],
                                    'item' => ['type' => 'STRING'],
                                    'nominal' => ['type' => 'INTEGER', 'nullable' => true],
                                    'kategori' => [
                                        'type' => 'STRING',
                                        'enum' => KategoriPengeluaran::values(),
                                    ],
                                    'dompet' => ['type' => 'STRING', 'nullable' => true],
                                    'dompet_tujuan' => ['type' => 'STRING', 'nullable' => true],
                                    'tanggal' => ['type' => 'STRING', 'nullable' => true],
                                ],
                                'required' => ['tipe', 'item', 'nominal', 'kategori', 'dompet', 'dompet_tujuan', 'tanggal'],
                            ],
                        ],
                        'perlu_konfirmasi' => ['type' => 'BOOLEAN'],
                        'catatan' => ['type' => 'STRING', 'nullable' => true],
                    ],
                    'required' => ['transaksi', 'perlu_konfirmasi', 'catatan'],
                ],
            ],
        ];

        $models = $this->candidateModels($apiKey);
        $lastError = null;
        $reachedAi = false;
        $timeout = $image !== null ? 25 : 15;

        foreach ($models as $model) {
            $validationFailed = false;

            for ($percobaan = 1; $percobaan <= self::MAX_ATTEMPTS; $percobaan++) {
                $validationFailed = false;

                try {
                    $res = $this->postGenerateContent($apiKey, $model, $payload, $timeout);
                } catch (ConnectionException $e) {
                    $lastError = "[{$model}] {$e->getMessage()}";
                    Log::warning('Koneksi Gemini gagal/timeout', [
                        'model' => $model,
                        'error' => $e->getMessage(),
                    ]);
                    break;
                }

                if (in_array($res->status(), [404, 429, 500, 502, 503, 504], true)) {
                    $errMsg = $res->json('error.message') ?? $res->body();
                    $lastError = "[{$model}] HTTP {$res->status()}: {$errMsg}";
                    Log::warning('Model Gemini bermasalah, coba berikutnya', [
                        'model' => $model,
                        'status' => $res->status(),
                        'error' => $errMsg,
                    ]);
                    break;
                }

                if ($res->failed()) {
                    $errMsg = $res->json('error.message') ?? $res->body();
                    throw new Exception("Gemini HTTP {$res->status()} (model: {$model}): {$errMsg}");
                }

                $reachedAi = true;

                $parts = $res->json('candidates.0.content.parts', []);
                $rawText = (string) collect($parts)
                    ->filter(fn ($p) => isset($p['text']) && empty($p['thought']))
                    ->pluck('text')
                    ->implode('');

                $decoded = json_decode(trim($rawText), true);

                if (! is_array($decoded)) {
                    Log::warning('Output AI bukan JSON valid', [
                        'model' => $model,
                        'percobaan' => $percobaan,
                        'raw' => $rawText,
                    ]);
                    $validationFailed = true;
                    continue;
                }

                $data = [
                    'transaksi' => $decoded['transaksi'] ?? null,
                    'perlu_konfirmasi' => $decoded['perlu_konfirmasi'] ?? null,
                    'catatan' => $decoded['catatan'] ?? null,
                ];

                try {
                    return $this->validator->validate($data);
                } catch (ValidationException $e) {
                    Log::warning('Output AI ditolak validator', [
                        'model' => $model,
                        'percobaan' => $percobaan,
                        'errors' => $e->errors(),
                    ]);
                    $validationFailed = true;
                }
            }

            if ($validationFailed && $reachedAi) {
                throw new RuntimeException('Output AI tidak valid setelah ' . self::MAX_ATTEMPTS . ' percobaan.');
            }
        }

        $tried = implode(', ', $models);
        throw new Exception("Semua model Gemini gagal ({$tried}). Error terakhir: {$lastError}");
    }

    private function postGenerateContent(string $apiKey, string $model, array $payload, int $timeout = 15)
    {
        return Http::timeout($timeout)
            ->withOptions([
                'force_ip_resolve' => 'v4',
                'version' => 1.1,
                'connect_timeout' => 8,
            ])
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'Expect' => '',
            ])
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", $payload);
    }

    /** @return list<string> */
    private function candidateModels(string $apiKey): array
    {
        $configured = config('ai.providers.gemini.model');
        if ($configured) {
            return [$configured];
        }

        $res = Http::timeout(10)
            ->withOptions(['force_ip_resolve' => 'v4', 'version' => 1.1])
            ->withHeaders(['x-goog-api-key' => $apiKey])
            ->get('https://generativelanguage.googleapis.com/v1beta/models');

        if ($res->failed()) {
            throw new Exception("Gagal mengambil daftar model Gemini (HTTP {$res->status()}): " . $res->body());
        }

        $excluded = ['tts', 'image', 'audio', 'embedding', 'live', 'robotics', 'computer-use', 'aqa', 'veo', 'imagen'];

        $models = collect($res->json('models', []))
            ->filter(function ($m) use ($excluded) {
                $name = strtolower($m['name'] ?? '');
                if (! str_contains($name, 'flash')) {
                    return false;
                }
                if (! in_array('generateContent', $m['supportedGenerationMethods'] ?? [], true)) {
                    return false;
                }
                foreach ($excluded as $skip) {
                    if (str_contains($name, $skip)) {
                        return false;
                    }
                }

                return true;
            })
            ->map(fn ($m) => str_replace('models/', '', $m['name']))
            ->sortBy(function (string $name) {
                $isLite = str_contains($name, 'flash-lite');
                $isLatest = str_contains($name, 'latest');
                $isPreview = str_contains($name, 'preview') || str_contains($name, 'exp');

                if ($isLite && ! $isLatest && ! $isPreview) return 1;
                if ($isLite && ! $isPreview) return 2;
                if ($isLite) return 3;
                if (! $isLatest && ! $isPreview) return 4;
                if (! $isLatest) return 5;

                return 6;
            })
            ->values()
            ->take(3)
            ->all();

        if (empty($models)) {
            throw new Exception('Tidak ada model Gemini flash yang tersedia untuk API key ini.');
        }

        return $models;
    }

    private function fewShotContents(ExpenseParserAgent $agent): array
    {
        $contents = [];
        foreach ($agent->messages() as $msg) {
            if ($msg instanceof Message) {
                $role = $msg->role === 'assistant' ? 'model' : 'user';
                $contents[] = ['role' => $role, 'parts' => [['text' => (string) $msg->content]]];
            }
        }

        return $contents;
    }
}
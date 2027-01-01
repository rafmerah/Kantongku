<?php

namespace App\Services;

use App\Ai\Agents\ExpenseInsightAgent;
use App\Models\Anggaran;
use App\Models\Dompet;
use App\Models\User;
use BackedEnum;
use Carbon\CarbonInterface;
use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExpenseInsightService
{
    public function answer(User $user, string $pertanyaan): string
    {
        $apiKey = config('ai.providers.gemini.key') ?: env('GEMINI_API_KEY');
        if (! $apiKey) {
            throw new Exception('GEMINI_API_KEY kosong atau belum terbaca di .env.');
        }

        $user->ensureDefaultWallets();

        $now = now('Asia/Jakarta');
        $today = $now->toDateString();
        $currentMonth = $now->format('Y-m');
        $prevMonth = $now->copy()->subMonthNoOverflow()->format('Y-m');

        $prompt = $this->buildPrompt($user, $pertanyaan, $today, $currentMonth, $prevMonth);
        $agent = new ExpenseInsightAgent($today);

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $agent->instructions()]],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $prompt]],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.3,
                'maxOutputTokens' => 600,
            ],
        ];

        $models = $this->candidateModels($apiKey);
        $lastError = null;

        foreach ($models as $model) {
            try {
                $res = Http::timeout(20)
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
            } catch (ConnectionException $e) {
                $lastError = "[{$model}] {$e->getMessage()}";
                Log::warning('Koneksi Gemini Insight gagal/timeout', [
                    'model' => $model,
                    'error' => $e->getMessage(),
                ]);
                continue;
            }

            if (in_array($res->status(), [404, 429, 500, 502, 503, 504], true)) {
                $errMsg = $res->json('error.message') ?? $res->body();
                $lastError = "[{$model}] HTTP {$res->status()}: {$errMsg}";
                Log::warning('Model Gemini Insight bermasalah, coba berikutnya', [
                    'model' => $model,
                    'status' => $res->status(),
                    'error' => $errMsg,
                ]);
                continue;
            }

            if ($res->failed()) {
                $errMsg = $res->json('error.message') ?? $res->body();
                throw new Exception("Gemini HTTP {$res->status()} (model: {$model}): {$errMsg}");
            }

            $parts = $res->json('candidates.0.content.parts', []);
            $text = trim((string) collect($parts)
                ->filter(fn ($p) => isset($p['text']) && empty($p['thought']))
                ->pluck('text')
                ->implode(''));

            if ($text !== '') {
                return $text;
            }
        }

        $tried = implode(', ', $models);
        throw new Exception("Semua model Gemini gagal menjawab ({$tried}). Error terakhir: {$lastError}");
    }

    private function buildPrompt(
        User $user,
        string $pertanyaan,
        string $today,
        string $currentMonth,
        string $prevMonth
    ): string {
        $dompetList = Dompet::untukTampilan($user->id);
        $saldoTotal = (int) collect($dompetList)->sum('saldo');
        $dompetLines = collect($dompetList)
            ->map(fn ($d) => "- {$d['nama']}: Rp " . number_format((int) $d['saldo'], 0, ',', '.'))
            ->implode("\n");

        $allTransaksi = $user->pengeluaran()
            ->with(['dompet', 'dompetTujuan'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $normalizeDate = static function ($val) use ($today): string {
            if ($val instanceof CarbonInterface) {
                return $val->format('Y-m-d');
            }
            $s = trim((string) $val);
            return $s !== '' ? substr($s, 0, 10) : $today;
        };

        $normalizeKategori = static function ($val): string {
            return $val instanceof BackedEnum ? (string) $val->value : (string) $val;
        };

        $bulanIniRows = $allTransaksi->filter(fn ($r) => str_starts_with($normalizeDate($r->tanggal), $currentMonth));
        $bulanLaluRows = $allTransaksi->filter(fn ($r) => str_starts_with($normalizeDate($r->tanggal), $prevMonth));

        $keluarBulanIni = (int) $bulanIniRows->where('tipe', 'keluar')->sum('nominal');
        $masukBulanIni = (int) $bulanIniRows->where('tipe', 'masuk')->sum('nominal');
        $keluarBulanLalu = (int) $bulanLaluRows->where('tipe', 'keluar')->sum('nominal');
        $masukBulanLalu = (int) $bulanLaluRows->where('tipe', 'masuk')->sum('nominal');

        $perKategori = $bulanIniRows
            ->where('tipe', 'keluar')
            ->groupBy(fn ($r) => $normalizeKategori($r->kategori))
            ->map(fn ($rows) => (int) $rows->sum('nominal'))
            ->sortDesc();

        $kategoriLines = $perKategori->isEmpty()
            ? '- Belum ada pengeluaran bulan ini.'
            : $perKategori->map(fn ($sum, $kat) => "- {$kat}: Rp " . number_format($sum, 0, ',', '.') . " ({$sum})")->implode("\n");

        $anggaranList = Anggaran::untukTampilan($user->id);
        $anggaranLines = collect($anggaranList)
            ->filter(fn ($a) => (int) ($a['batas'] ?? 0) > 0)
            ->map(function ($a) use ($perKategori) {
                $kat = $a['kategori'];
                $batas = (int) $a['batas'];
                $terpakai = (int) ($perKategori[$kat] ?? 0);
                $sisa = $batas - $terpakai;
                return "- {$kat}: terpakai Rp " . number_format($terpakai, 0, ',', '.')
                    . ' dari batas Rp ' . number_format($batas, 0, ',', '.')
                    . ' (sisa: Rp ' . number_format($sisa, 0, ',', '.') . ')';
            })
            ->implode("\n");

        if ($anggaranLines === '') {
            $anggaranLines = '- Belum ada anggaran yang diatur.';
        }

        $recentLines = $allTransaksi
            ->take(40)
            ->map(function ($r) use ($normalizeDate, $normalizeKategori) {
                $tgl = $normalizeDate($r->tanggal);
                $tipe = $r->tipe ?: 'keluar';
                $kat = $normalizeKategori($r->kategori);
                $dompet = $r->dompet?->nama ?? '-';
                $nom = (int) $r->nominal;
                return "- [{$tgl}] ({$tipe}) {$r->item} | nominal: {$nom} (Rp " . number_format($nom, 0, ',', '.') . ") | kategori: {$kat} | dompet: {$dompet}";
            })
            ->implode("\n");

        if ($recentLines === '') {
            $recentLines = '- Belum ada riwayat transaksi.';
        }

        return <<<TEXT
DATA KEUANGAN PENGGUNA (Hari ini: {$today})

1. SALDO DOMPET (Total: Rp {$saldoTotal}):
{$dompetLines}

2. RINGKASAN ARUS KAS:
- Bulan ini ({$currentMonth}): Keluar Rp {$keluarBulanIni} | Masuk Rp {$masukBulanIni}
- Bulan lalu ({$prevMonth}): Keluar Rp {$keluarBulanLalu} | Masuk Rp {$masukBulanLalu}

3. PENGELUARAN PER KATEGORI BULAN INI ({$currentMonth}):
{$kategoriLines}

4. STATUS ANGGARAN BULAN INI ({$currentMonth}):
{$anggaranLines}

5. RIWAYAT TRANSAKSI TERBARU:
{$recentLines}

PERTANYAAN PENGGUNA:
{$pertanyaan}
TEXT;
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
}
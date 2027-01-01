<?php

namespace App\Http\Controllers;

use App\Enums\KategoriPengeluaran;
use App\Models\Anggaran;
use App\Models\Dompet;
use App\Models\Pengeluaran;
use App\Models\User;
use App\Services\ExpenseInsightService;
use App\Services\ExpenseParserService;
use BackedEnum;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ExpenseChatController extends Controller
{
    private function formatItem(Pengeluaran $row): array
    {
        $kategori = $row->kategori instanceof BackedEnum
            ? $row->kategori->value
            : (string) $row->kategori;

        $tanggal = $row->tanggal ?? $row->created_at;
        $tanggalYmd = $tanggal ? $tanggal->format('Y-m-d') : now()->format('Y-m-d');
        $bulanYm = $tanggal ? $tanggal->format('Y-m') : now()->format('Y-m');
        $jam = $row->created_at?->format('H:i') ?? '';

        return [
            'id' => $row->id,
            'tipe' => $row->tipe ?: 'keluar',
            'dompet_id' => $row->dompet_id,
            'dompet_nama' => $row->dompet?->nama,
            'dompet_tujuan_id' => $row->dompet_tujuan_id,
            'dompet_tujuan_nama' => $row->dompetTujuan?->nama,
            'item' => $row->item,
            'nominal' => (int) $row->nominal,
            'kategori' => $kategori,
            'waktu' => trim(($tanggal ? $tanggal->format('d/m/Y') : '-') . ($jam ? " · {$jam}" : '')),
            'tanggal_ymd' => $tanggalYmd,
            'bulan_ym' => $bulanYm,
            'created_at' => $row->created_at?->toIso8601String(),
        ];
    }

    private function resolveDompetId(User $user, ?string $namaDompet, bool $allowFallback = true): ?int
    {
        $dompets = $user->dompet()->orderBy('id')->get();
        if ($dompets->isEmpty()) {
            $user->ensureDefaultWallets();
            $dompets = $user->dompet()->orderBy('id')->get();
        }

        if ($namaDompet !== null && trim($namaDompet) !== '') {
            $needle = mb_strtolower(trim($namaDompet));
            $exact = $dompets->first(fn(Dompet $d) => mb_strtolower($d->nama) === $needle);
            if ($exact) {
                return $exact->id;
            }

            $partial = $dompets->first(fn(Dompet $d) => str_contains(mb_strtolower($d->nama), $needle) || str_contains($needle, mb_strtolower($d->nama)));
            if ($partial) {
                return $partial->id;
            }
        }

        return $allowFallback ? $dompets->first()?->id : null;
    }

    private function summaryPayload(User $user): array
    {
        $dompetData = Dompet::untukTampilan($user->id);
        $saldoTotal = (int) collect($dompetData)->sum('saldo');
        $totalKeluar = (int) $user->pengeluaran()->where('tipe', 'keluar')->sum('nominal');

        return [
            'total' => $totalKeluar,
            'dompetData' => $dompetData,
            'saldoTotal' => $saldoTotal,
        ];
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $user->ensureDefaultWallets();
        \App\Models\TransaksiRutin::prosesJatuhTempoUntukUser($user->id);
        $pengeluaran = $user->pengeluaran()
            ->with(['dompet', 'dompetTujuan'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $summary = $this->summaryPayload($user);

        return view('kantongku', [
            'pengeluaranData' => $pengeluaran->map(fn(Pengeluaran $row) => $this->formatItem($row))->values(),
            'anggaranData' => Anggaran::untukTampilan($user->id),
            'dompetData' => $summary['dompetData'],
            'saldoTotal' => $summary['saldoTotal'],
            'kategoriOptions' => KategoriPengeluaran::values(),
            'total' => $summary['total'],
            'filterMeta' => [
                'today' => now()->format('Y-m-d'),
                'weekStart' => now()->startOfWeek()->format('Y-m-d'),
                'currentMonth' => now()->format('Y-m'),
            ],
        ]);
    }

    public function store(Request $request, ExpenseParserService $parser): JsonResponse
    {
        $request->validate([
            'pesan' => ['nullable', 'string', 'max:500', 'required_without:struk'],
            'struk' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'pesan.required_without' => 'Tulis catatan transaksi atau unggah foto struk terlebih dahulu.',
            'struk.mimes' => 'Format foto struk harus JPG, PNG, atau WebP.',
            'struk.max' => 'Ukuran foto struk maksimal 5 MB.',
        ]);

        $user = $request->user();
        $user->ensureDefaultWallets();

        $dompetNames = $user->dompet()->orderBy('id')->pluck('nama')->all();
        $today = now()->format('Y-m-d');
        $pesan = trim((string) $request->input('pesan', ''));

        $imagePayload = null;
        if ($request->hasFile('struk')) {
            $file = $request->file('struk');
            $rawBytes = file_get_contents($file->getRealPath());
            if ($rawBytes !== false && $rawBytes !== '') {
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
                $detectedMime = $file->getMimeType();
                $clientMime = $file->getClientMimeType();

                $mimeType = in_array($detectedMime, $allowedMimes, true)
                    ? $detectedMime
                    : (in_array($clientMime, $allowedMimes, true) ? $clientMime : 'image/jpeg');

                $imagePayload = [
                    'mime_type' => $mimeType,
                    'data' => base64_encode($rawBytes),
                ];
            }
        }

        try {
            $hasil = $parser->parse($pesan, $dompetNames, $today, $imagePayload);
        } catch (RuntimeException) {
            return response()->json([
                'message' => 'Maaf, aku belum paham catatannya. Coba tulis lebih jelas atau unggah foto struk yang lebih terang.',
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Layanan AI sedang bermasalah. Cek API key di .env atau file log Laravel.',
            ], 503);
        }

        $transaksi = collect($hasil['transaksi']);

        $disimpan = DB::transaction(fn() => $transaksi
            ->whereNotNull('nominal')
            ->map(function ($t) use ($user, $today) {
                $tipe = $t['tipe'] ?? 'keluar';
                $dompetId = $this->resolveDompetId($user, $t['dompet'] ?? null);
                $dompetTujuanId = null;

                if ($tipe === 'transfer') {
                    $dompetTujuanId = $this->resolveDompetId($user, $t['dompet_tujuan'] ?? null, false);
                    if (!$dompetTujuanId || $dompetTujuanId === $dompetId) {
                        $alternatif = $user->dompet()->where('id', '!=', $dompetId)->orderBy('id')->value('id');
                        if ($alternatif) {
                            $dompetTujuanId = $alternatif;
                        } else {
                            $tipe = 'keluar';
                        }
                    }
                }

                $row = $user->pengeluaran()->create([
                    'tipe' => $tipe,
                    'dompet_id' => $dompetId,
                    'dompet_tujuan_id' => $dompetTujuanId,
                    'item' => $t['item'],
                    'nominal' => $t['nominal'],
                    'kategori' => $tipe === 'transfer' ? 'lainnya' : $t['kategori'],
                    'tanggal' => $t['tanggal'] ?? $today,
                ]);
                $row->load(['dompet', 'dompetTujuan']);

                return $this->formatItem($row);
            })
            ->values());

        $perluKonfirmasi = $transaksi
            ->whereNull('nominal')
            ->map(function ($t) use ($user, $today) {
                return [
                    'tipe' => $t['tipe'] ?? 'keluar',
                    'item' => $t['item'],
                    'kategori' => $t['kategori'],
                    'dompet_id' => $this->resolveDompetId($user, $t['dompet'] ?? null),
                    'dompet_tujuan_id' => $this->resolveDompetId($user, $t['dompet_tujuan'] ?? null, false),
                    'tanggal' => $t['tanggal'] ?? $today,
                ];
            })
            ->values();

        return response()->json(array_merge([
            'disimpan' => $disimpan,
            'perlu_konfirmasi' => $perluKonfirmasi,
            'catatan' => $hasil['catatan'],
        ], $this->summaryPayload($user)));
    }

    public function tanya(Request $request, ExpenseInsightService $insight): JsonResponse
    {
        $data = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:300'],
        ], [
            'pertanyaan.required' => 'Tulis pertanyaanmu terlebih dahulu.',
            'pertanyaan.max' => 'Pertanyaan maksimal 300 karakter.',
        ]);

        try {
            $jawaban = $insight->answer($request->user(), trim($data['pertanyaan']));
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Layanan AI sedang bermasalah. Coba lagi beberapa saat.',
            ], 503);
        }

        return response()->json([
            'jawaban' => $jawaban,
        ]);
    }

    public function storeManual(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->ensureDefaultWallets();

        $tipe = $request->input('tipe', 'keluar');
        $isTransfer = $tipe === 'transfer';

        $data = $request->validate([
            'tipe' => ['sometimes', 'required', Rule::in(['masuk', 'keluar', 'transfer'])],
            'item' => [$isTransfer ? 'nullable' : 'required', 'string', 'max:100'],
            'nominal' => ['required', 'integer', 'min:1', 'max:50000000'],
            'kategori' => [$isTransfer ? 'nullable' : 'required', Rule::enum(KategoriPengeluaran::class)],
            'dompet_id' => [
                $isTransfer ? 'required' : 'nullable',
                'integer',
                Rule::exists('dompets', 'id')->where('user_id', $user->id),
            ],
            'dompet_tujuan_id' => [
                $isTransfer ? 'required' : 'nullable',
                'integer',
                'different:dompet_id',
                Rule::exists('dompets', 'id')->where('user_id', $user->id),
            ],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ], [
            'dompet_tujuan_id.different' => 'Dompet asal dan dompet tujuan tidak boleh sama.',
        ]);

        $dompetAsalId = $data['dompet_id'] ?? $user->dompet()->orderBy('id')->value('id');
        $dompetTujuanId = $isTransfer ? ($data['dompet_tujuan_id'] ?? null) : null;

        $itemNama = trim((string) ($data['item'] ?? ''));
        if ($itemNama === '' && $isTransfer) {
            $tujuanNama = Dompet::whereKey($dompetTujuanId)->value('nama') ?? 'Dompet';
            $itemNama = "Transfer ke {$tujuanNama}";
        }

        $row = $user->pengeluaran()->create([
            'tipe' => $tipe,
            'dompet_id' => $dompetAsalId,
            'dompet_tujuan_id' => $dompetTujuanId,
            'item' => $itemNama,
            'nominal' => $data['nominal'],
            'kategori' => $isTransfer ? 'lainnya' : $data['kategori'],
            'tanggal' => $data['tanggal'] ?? now()->format('Y-m-d'),
        ]);
        $row->load(['dompet', 'dompetTujuan']);

        return response()->json(array_merge([
            'disimpan' => $this->formatItem($row),
        ], $this->summaryPayload($user)), 201);
    }

    public function update(Request $request, Pengeluaran $pengeluaran): JsonResponse
    {
        $user = $request->user();
        abort_unless((int) $pengeluaran->user_id === (int) $user->id, 403, 'Tidak diizinkan mengubah data ini.');

        $targetTipe = $request->input('tipe', $pengeluaran->tipe ?: 'keluar');
        $isTransfer = $targetTipe === 'transfer';

        $data = $request->validate([
            'tipe' => ['sometimes', 'required', Rule::in(['masuk', 'keluar', 'transfer'])],
            'item' => ['sometimes', 'required', 'string', 'max:100'],
            'nominal' => ['sometimes', 'required', 'integer', 'min:1', 'max:50000000'],
            'kategori' => ['sometimes', 'required', Rule::enum(KategoriPengeluaran::class)],
            'dompet_id' => [
                'sometimes',
                $isTransfer ? 'required' : 'nullable',
                'integer',
                Rule::exists('dompets', 'id')->where('user_id', $user->id),
            ],
            'dompet_tujuan_id' => [
                $isTransfer ? 'required' : 'nullable',
                'integer',
                'different:dompet_id',
                Rule::exists('dompets', 'id')->where('user_id', $user->id),
            ],
            'tanggal' => ['sometimes', 'required', 'date_format:Y-m-d'],
        ], [
            'dompet_tujuan_id.different' => 'Dompet asal dan dompet tujuan tidak boleh sama.',
        ]);

        if (empty($data)) {
            return response()->json(['message' => 'Tidak ada data yang diubah.'], 422);
        }

        if (!$isTransfer) {
            $data['dompet_tujuan_id'] = null;
        }

        $pengeluaran->update($data);
        $pengeluaran->load(['dompet', 'dompetTujuan']);

        return response()->json(array_merge([
            'diperbarui' => $this->formatItem($pengeluaran),
        ], $this->summaryPayload($user)));
    }

    public function destroy(Request $request, Pengeluaran $pengeluaran): JsonResponse
    {
        $user = $request->user();
        abort_unless((int) $pengeluaran->user_id === (int) $user->id, 403, 'Tidak diizinkan menghapus data ini.');

        $pengeluaran->delete();

        return response()->json(array_merge([
            'dihapus' => $pengeluaran->id,
        ], $this->summaryPayload($user)));
    }

    public function restore(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $pengeluaran = Pengeluaran::onlyTrashed()->findOrFail($id);
        abort_unless((int) $pengeluaran->user_id === (int) $user->id, 403, 'Tidak diizinkan memulihkan data ini.');

        $pengeluaran->restore();
        $pengeluaran->load(['dompet', 'dompetTujuan']);

        return response()->json(array_merge([
            'dipulihkan' => $this->formatItem($pengeluaran),
        ], $this->summaryPayload($user)));
    }
}
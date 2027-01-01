<?php

namespace App\Http\Controllers;

use App\Enums\KategoriPengeluaran;
use App\Models\Dompet;
use App\Models\Pengeluaran;
use App\Models\User;
use BackedEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    private const PERIOD_LABELS = [
        'hari_ini' => 'Hari Ini',
        'minggu_ini' => 'Minggu Ini',
        'bulan_ini' => 'Bulan Ini',
        'semua' => 'Semua Waktu',
    ];

    private function resolveFilters(User $user, Request $request): array
    {
        $periode = (string) $request->query('periode', 'bulan_ini');
        if (! array_key_exists($periode, self::PERIOD_LABELS)) {
            $periode = 'bulan_ini';
        }

        $kategori = trim((string) $request->query('kategori', ''));
        if ($kategori !== '' && ! in_array($kategori, KategoriPengeluaran::values(), true)) {
            $kategori = '';
        }

        $dompetId = (int) $request->query('dompet', 0);
        $dompetNama = null;
        if ($dompetId > 0) {
            $dompetNama = $user->dompet()->whereKey($dompetId)->value('nama');
            if (! $dompetNama) {
                $dompetId = 0;
            }
        }

        $search = trim((string) $request->query('q', ''));

        return [
            'periode' => $periode,
            'periode_label' => self::PERIOD_LABELS[$periode],
            'kategori' => $kategori,
            'dompet_id' => $dompetId,
            'dompet_nama' => $dompetNama,
            'q' => $search,
        ];
    }

    private function buildFilteredQuery(User $user, array $filters): HasMany
    {
        $query = $user->pengeluaran()->with(['dompet', 'dompetTujuan']);

        $today = now()->format('Y-m-d');
        if ($filters['periode'] === 'hari_ini') {
            $query->whereDate('tanggal', $today);
        } elseif ($filters['periode'] === 'minggu_ini') {
            $weekStart = now()->startOfWeek()->format('Y-m-d');
            $query->whereDate('tanggal', '>=', $weekStart)
                ->whereDate('tanggal', '<=', $today);
        } elseif ($filters['periode'] === 'bulan_ini') {
            $monthStart = now()->startOfMonth()->format('Y-m-d');
            $monthEnd = now()->endOfMonth()->format('Y-m-d');
            $query->whereDate('tanggal', '>=', $monthStart)
                ->whereDate('tanggal', '<=', $monthEnd);
        }

        if ($filters['kategori'] !== '') {
            $query->where('tipe', '!=', 'transfer')
                ->where('kategori', $filters['kategori']);
        }

        if ($filters['dompet_id'] > 0) {
            $dompetId = $filters['dompet_id'];
            $query->where(function (Builder $q) use ($dompetId) {
                $q->where('dompet_id', $dompetId)
                    ->orWhere('dompet_tujuan_id', $dompetId);
            });
        }

        if ($filters['q'] !== '') {
            $query->where('item', 'like', '%' . $filters['q'] . '%');
        }

        return $query->orderByDesc('tanggal')->orderByDesc('id');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $user = $request->user();
        $user->ensureDefaultWallets();

        $filters = $this->resolveFilters($user, $request);
        $rows = $this->buildFilteredQuery($user, $filters)->get();

        $filename = sprintf(
            'kantongku-%s-%s.csv',
            str_replace('_', '-', $filters['periode']),
            now()->format('Y-m-d')
        );

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Tanggal',
                'Tipe',
                'Item',
                'Kategori',
                'Dompet Asal',
                'Dompet Tujuan',
                'Nominal (Rp)',
            ]);

            foreach ($rows as $row) {
                $tipe = $row->tipe ?: 'keluar';
                $kategori = $tipe === 'transfer'
                    ? 'transfer'
                    : ($row->kategori instanceof BackedEnum ? $row->kategori->value : (string) $row->kategori);

                fputcsv($out, [
                    $row->tanggal ? $row->tanggal->format('Y-m-d') : '-',
                    strtoupper($tipe),
                    $row->item,
                    str_replace('_', ' ', $kategori),
                    $row->dompet?->nama ?? '-',
                    $row->dompetTujuan?->nama ?? '-',
                    (int) $row->nominal,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function cetak(Request $request): View
    {
        $user = $request->user();
        $user->ensureDefaultWallets();

        $filters = $this->resolveFilters($user, $request);
        $rows = $this->buildFilteredQuery($user, $filters)->get();

        $totalKeluar = (int) $rows->where('tipe', 'keluar')->sum('nominal');
        $totalMasuk = (int) $rows->where('tipe', 'masuk')->sum('nominal');

        $perKategori = $rows->where('tipe', 'keluar')
            ->groupBy(function (Pengeluaran $r) {
                return $r->kategori instanceof BackedEnum ? $r->kategori->value : (string) $r->kategori;
            })
            ->map(fn ($items) => (int) $items->sum('nominal'))
            ->sortDesc();

        $dompetData = Dompet::untukTampilan($user->id);
        $saldoTotal = (int) collect($dompetData)->sum('saldo');

        return view('laporan-kantongku', [
            'user' => $user,
            'filters' => $filters,
            'rows' => $rows,
            'totalKeluar' => $totalKeluar,
            'totalMasuk' => $totalMasuk,
            'perKategori' => $perKategori,
            'dompetData' => $dompetData,
            'saldoTotal' => $saldoTotal,
            'printedAt' => now()->format('d/m/Y H:i'),
        ]);
    }
}
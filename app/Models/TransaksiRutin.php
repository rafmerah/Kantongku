<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TransaksiRutin extends Model
{
    protected $table = 'transaksi_rutins';

    protected $fillable = [
        'user_id',
        'dompet_id',
        'tipe',
        'item',
        'nominal',
        'kategori',
        'frekuensi',
        'tanggal_berikutnya',
        'terakhir_dieksekusi',
        'aktif',
    ];

    protected $casts = [
        'nominal' => 'integer',
        'tanggal_berikutnya' => 'date',
        'terakhir_dieksekusi' => 'date',
        'aktif' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dompet(): BelongsTo
    {
        return $this->belongsTo(Dompet::class);
    }

    public static function hitungTanggalBerikutnya(Carbon $dari, string $frekuensi): Carbon
    {
        return match ($frekuensi) {
            'harian' => $dari->copy()->addDay(),
            'mingguan' => $dari->copy()->addWeek(),
            default => $dari->copy()->addMonthNoOverflow(),
        };
    }

    /**
     * Mengeksekusi semua jadwal rutin aktif milik user yang tanggal_berikutnya <= hari ini.
     * Mengembalikan jumlah transaksi baru yang otomatis tercatat.
     */
    public static function prosesJatuhTempoUntukUser(int $userId): int
    {
        $today = now()->startOfDay();
        $todayStr = $today->format('Y-m-d');

        $dueIds = self::where('user_id', $userId)
            ->where('aktif', true)
            ->whereDate('tanggal_berikutnya', '<=', $todayStr)
            ->pluck('id');

        if ($dueIds->isEmpty()) {
            return 0;
        }

        $generated = 0;

        DB::transaction(function () use ($dueIds, $today, $todayStr, &$generated) {
            foreach ($dueIds as $id) {
                $rutin = self::whereKey($id)->lockForUpdate()->first();
                if (! $rutin || ! $rutin->aktif || ! $rutin->tanggal_berikutnya) {
                    continue;
                }

                $nextDate = $rutin->tanggal_berikutnya->copy()->startOfDay();
                $guard = 0;

                while ($nextDate->lte($today) && $guard < 24) {
                    Pengeluaran::create([
                        'user_id' => $rutin->user_id,
                        'dompet_id' => $rutin->dompet_id,
                        'tipe' => $rutin->tipe,
                        'item' => $rutin->item . ' (Rutin)',
                        'nominal' => $rutin->nominal,
                        'kategori' => $rutin->kategori,
                        'tanggal' => $nextDate->format('Y-m-d'),
                    ]);

                    $generated++;
                    $guard++;
                    $nextDate = self::hitungTanggalBerikutnya($nextDate, $rutin->frekuensi);
                }

                if ($guard > 0) {
                    $rutin->update([
                        'tanggal_berikutnya' => $nextDate->format('Y-m-d'),
                        'terakhir_dieksekusi' => $todayStr,
                    ]);
                }
            }
        });

        return $generated;
    }
}
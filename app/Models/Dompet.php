<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dompet extends Model
{
    protected $table = 'dompets';

    protected $fillable = [
        'user_id',
        'nama',
        'saldo_awal',
        'ikon_warna',
    ];

    protected $casts = [
        'saldo_awal' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(Pengeluaran::class, 'dompet_id');
    }

    public function transferMasuk(): HasMany
    {
        return $this->hasMany(Pengeluaran::class, 'dompet_tujuan_id')->where('tipe', 'transfer');
    }

    public function hitungSaldo(): int
    {
        $masuk = (int) $this->pengeluaran()->where('tipe', 'masuk')->sum('nominal');
        $transferIn = (int) $this->transferMasuk()->sum('nominal');
        $keluar = (int) $this->pengeluaran()->whereIn('tipe', ['keluar', 'transfer'])->sum('nominal');

        return (int) $this->saldo_awal + $masuk + $transferIn - $keluar;
    }

    /**
     * @return list<array{id: int, nama: string, saldo_awal: int, saldo: int, ikon_warna: string}>
     */
    public static function untukTampilan(int $userId): array
    {
        $dompets = static::where('user_id', $userId)
            ->withSum(['pengeluaran as total_masuk' => fn ($q) => $q->where('tipe', 'masuk')], 'nominal')
            ->withSum(['transferMasuk as total_transfer_masuk'], 'nominal')
            ->withSum(['pengeluaran as total_keluar' => fn ($q) => $q->whereIn('tipe', ['keluar', 'transfer'])], 'nominal')
            ->orderBy('id')
            ->get();

        return $dompets->map(function (Dompet $d) {
            $masuk = (int) ($d->total_masuk ?? 0) + (int) ($d->total_transfer_masuk ?? 0);
            $keluar = (int) ($d->total_keluar ?? 0);
            $saldo = (int) $d->saldo_awal + $masuk - $keluar;

            return [
                'id' => $d->id,
                'nama' => $d->nama,
                'saldo_awal' => (int) $d->saldo_awal,
                'saldo' => $saldo,
                'ikon_warna' => $d->ikon_warna ?: 'cat-4',
            ];
        })->all();
    }
}
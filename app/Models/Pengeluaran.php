<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengeluaran extends Model
{
    use SoftDeletes;

    protected $table = 'pengeluarans';

    protected $fillable = [
        'user_id',
        'dompet_id',
        'dompet_tujuan_id',
        'tipe',
        'item',
        'nominal',
        'kategori',
        'tanggal',
    ];

    protected $casts = [
        'nominal' => 'integer',
        'tanggal' => 'date:Y-m-d',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dompet(): BelongsTo
    {
        return $this->belongsTo(Dompet::class, 'dompet_id');
    }

    public function dompetTujuan(): BelongsTo
    {
        return $this->belongsTo(Dompet::class, 'dompet_tujuan_id');
    }
}
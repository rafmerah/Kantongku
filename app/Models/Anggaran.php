<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggaran extends Model
{
   protected $fillable = [
    'user_id',
    'kategori',
    'batas',
];

public static function untukTampilan(?int $userId = null): array
{
    $userId ??= auth()->id() ?? \App\Models\User::query()->value('id');

    return static::when($userId, fn ($q) => $q->where('user_id', $userId))
        ->orderBy('id')
        ->get(['kategori', 'batas'])
        ->map(fn ($row) => [
            'kategori' => $row->kategori,
            'batas' => (int) $row->batas,
        ])
        ->all();
}
    }

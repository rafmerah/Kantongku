<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (User $user) {
            $user->ensureDefaultWallets();
        });
    }

    public function ensureDefaultWallets(): void
    {
        if ($this->dompet()->exists()) {
            return;
        }

        $this->dompet()->createMany([
            ['nama' => 'Tunai', 'saldo_awal' => 0, 'ikon_warna' => 'cat-4'],
            ['nama' => 'Rekening Bank', 'saldo_awal' => 0, 'ikon_warna' => 'cat-6'],
        ]);
    }

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(Pengeluaran::class);
    }
    public function transaksiRutin(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TransaksiRutin::class);
    }
    public function anggaran(): HasMany
    {
        return $this->hasMany(Anggaran::class);
    }

    public function dompet(): HasMany
    {
        return $this->hasMany(Dompet::class);
    }
}
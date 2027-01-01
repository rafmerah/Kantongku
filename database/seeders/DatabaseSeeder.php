<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@doscom.org'],
            [
                'name' => 'Mahasiswa Demo',
                'password' => 'password',
            ]
        );

        $user->ensureDefaultWallets();
    }
}
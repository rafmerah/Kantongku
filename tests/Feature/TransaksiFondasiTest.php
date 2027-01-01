<?php

namespace Tests\Feature;

use App\Enums\KategoriPengeluaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TransaksiFondasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/kantongku')->assertRedirect(route('login'));
        $this->postJson('/pengeluaran/manual', [])->assertUnauthorized();
        $this->postJson('/pengeluaran/tanya', ['pertanyaan' => 'cek'])->assertUnauthorized();
    }

    public function test_registrasi_membuat_akun_dan_dua_dompet_default(): void
    {
        $res = $this->post('/register', [
            'name' => 'Rafa Alifky',
            'email' => 'rafa@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $res->assertRedirect(route('kantongku'));
        $user = User::where('email', 'rafa@example.com')->firstOrFail();
        $this->assertSame(2, $user->dompet()->count());
        $this->assertDatabaseHas('dompets', ['user_id' => $user->id, 'nama' => 'Tunai']);
        $this->assertDatabaseHas('dompets', ['user_id' => $user->id, 'nama' => 'Rekening Bank']);
    }

    public function test_isolasi_data_antar_pengguna(): void
    {
        $userA = User::create(['name' => 'User A', 'email' => 'a@example.com', 'password' => 'password']);
        $userB = User::create(['name' => 'User B', 'email' => 'b@example.com', 'password' => 'password']);

        $dompetB = $userB->dompet()->first();
        $transaksiB = $userB->pengeluaran()->create([
            'dompet_id' => $dompetB->id,
            'tipe' => 'keluar',
            'item' => 'Rahasia B',
            'nominal' => 50000,
            'kategori' => KategoriPengeluaran::Makanan->value,
            'tanggal' => '2026-12-30',
        ]);

        $this->actingAs($userA);

        $this->patchJson("/pengeluaran/{$transaksiB->id}", ['nominal' => 1000])->assertForbidden();
        $this->deleteJson("/pengeluaran/{$transaksiB->id}")->assertForbidden();
        $this->patchJson("/dompet/{$dompetB->id}", ['nama' => 'Hack'])->assertForbidden();
    }

    public function test_pemasukan_pengeluaran_dan_kalkulasi_saldo_dompet(): void
    {
        $user = User::create(['name' => 'Rafa', 'email' => 'rafa@example.com', 'password' => 'password']);
        $tunai = $user->dompet()->where('nama', 'Tunai')->first();
        $tunai->update(['saldo_awal' => 100000]);

        $this->actingAs($user);

        $this->postJson('/pengeluaran/manual', [
            'tipe' => 'masuk',
            'item' => 'Kiriman orang tua',
            'nominal' => 500000,
            'kategori' => KategoriPengeluaran::Lainnya->value,
            'dompet_id' => $tunai->id,
            'tanggal' => '2026-12-29',
        ])->assertCreated();

        $res = $this->postJson('/pengeluaran/manual', [
            'tipe' => 'keluar',
            'item' => 'Nasi padang',
            'nominal' => 35000,
            'kategori' => KategoriPengeluaran::Makanan->value,
            'dompet_id' => $tunai->id,
            'tanggal' => '2026-12-30',
        ])->assertCreated();

        $this->assertSame(565000, $tunai->fresh()->hitungSaldo());
        $this->assertSame(565000, $res->json('saldoTotal'));
    }

    public function test_transfer_antar_dompet_tidak_mengubah_saldo_total_atau_pengeluaran(): void
    {
        $user = User::create(['name' => 'Rafa', 'email' => 'rafa@example.com', 'password' => 'password']);
        $tunai = $user->dompet()->where('nama', 'Tunai')->first();
        $bank = $user->dompet()->where('nama', 'Rekening Bank')->first();

        $tunai->update(['saldo_awal' => 100000]);
        $bank->update(['saldo_awal' => 300000]);

        $this->actingAs($user);

        $this->postJson('/pengeluaran/manual', [
            'tipe' => 'transfer',
            'nominal' => 50000,
            'dompet_id' => $bank->id,
            'dompet_tujuan_id' => $bank->id,
        ])->assertStatus(422);

        $res = $this->postJson('/pengeluaran/manual', [
            'tipe' => 'transfer',
            'item' => 'Tarik tunai ATM',
            'nominal' => 100000,
            'dompet_id' => $bank->id,
            'dompet_tujuan_id' => $tunai->id,
            'tanggal' => '2026-12-30',
        ])->assertCreated();

        $this->assertSame(200000, $bank->fresh()->hitungSaldo());
        $this->assertSame(200000, $tunai->fresh()->hitungSaldo());
        $this->assertSame(400000, $res->json('saldoTotal'));
        $this->assertSame(0, $res->json('total'));
    }

    public function test_scan_struk_gambar_dengan_ai_multimodal(): void
    {
        config(['ai.providers.gemini.key' => 'fake-key', 'ai.providers.gemini.model' => 'gemini-2.5-flash-lite']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'transaksi' => [
                                            [
                                                'tipe' => 'keluar',
                                                'item' => 'Belanja Indomaret',
                                                'nominal' => 42500,
                                                'kategori' => 'makanan',
                                                'dompet' => 'Rekening Bank',
                                                'dompet_tujuan' => null,
                                                'tanggal' => '2026-12-30',
                                            ]
                                        ],
                                        'perlu_konfirmasi' => false,
                                        'catatan' => null,
                                    ]),
                                ]
                            ],
                        ],
                    ]
                ],
            ], 200),
        ]);

        $user = User::create(['name' => 'Rafa', 'email' => 'rafa@example.com', 'password' => 'password']);
        $bank = $user->dompet()->where('nama', 'Rekening Bank')->first();
        $bank->update(['saldo_awal' => 200000]);

        $this->actingAs($user);

        $this->postJson('/pengeluaran/chat', [])->assertStatus(422);

        $dummyJpeg = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00\xFF\xD9";
        $file = UploadedFile::fake()->createWithContent('struk-indomaret.jpg', $dummyJpeg);

        $res = $this->post('/pengeluaran/chat', [
            'pesan' => 'bayar pakai Rekening Bank',
            'struk' => $file,
        ], ['Accept' => 'application/json']);

        $res->assertOk()
            ->assertJsonPath('disimpan.0.item', 'Belanja Indomaret')
            ->assertJsonPath('disimpan.0.nominal', 42500)
            ->assertJsonPath('disimpan.0.dompet_nama', 'Rekening Bank');

        $this->assertSame(157500, $bank->fresh()->hitungSaldo());

        Http::assertSent(function ($request) {
            $body = $request->data();
            $lastContent = end($body['contents']);
            return isset($lastContent['parts'][0]['inlineData']['mimeType'])
                && $lastContent['parts'][0]['inlineData']['mimeType'] === 'image/jpeg';
        });
    }

    public function test_asisten_tanya_jawab_keuangan_dengan_ai_insight(): void
    {
        config(['ai.providers.gemini.key' => 'fake-key', 'ai.providers.gemini.model' => 'gemini-2.5-flash-lite']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => 'Pengeluaran terbesar bulan ini ada di kategori **makanan** sebesar **Rp 75.000**.',
                                ]
                            ],
                        ],
                    ]
                ],
            ], 200),
        ]);

        $user = User::create(['name' => 'Rafa', 'email' => 'rafa@example.com', 'password' => 'password']);
        $tunai = $user->dompet()->where('nama', 'Tunai')->first();

        $user->pengeluaran()->create([
            'dompet_id' => $tunai->id,
            'tipe' => 'keluar',
            'item' => 'Nasi goreng spesial',
            'nominal' => 75000,
            'kategori' => KategoriPengeluaran::Makanan->value,
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $this->actingAs($user);

        $this->postJson('/pengeluaran/tanya', ['pertanyaan' => ''])->assertStatus(422);

        $res = $this->postJson('/pengeluaran/tanya', [
            'pertanyaan' => 'Bulan ini paling boros di kategori apa?',
        ]);

        $res->assertOk()
            ->assertJsonPath('jawaban', 'Pengeluaran terbesar bulan ini ada di kategori **makanan** sebesar **Rp 75.000**.');

        Http::assertSent(function ($request) {
            $promptText = $request->data()['contents'][0]['parts'][0]['text'] ?? '';
            return str_contains($promptText, 'Nasi goreng spesial')
                && str_contains($promptText, '75000');
        });
    }

    public function test_soft_delete_dan_restore_transaksi(): void
    {
        $user = User::create(['name' => 'Rafa', 'email' => 'rafa@example.com', 'password' => 'password']);
        $this->actingAs($user);

        $row = $user->pengeluaran()->create([
            'dompet_id' => $user->dompet()->first()->id,
            'tipe' => 'keluar',
            'item' => 'Kopi susu',
            'nominal' => 18000,
            'kategori' => KategoriPengeluaran::JajanKopi->value,
            'tanggal' => '2026-12-30',
        ]);

        $this->deleteJson("/pengeluaran/{$row->id}")->assertOk();
        $this->assertSoftDeleted('pengeluarans', ['id' => $row->id]);

        $this->postJson("/pengeluaran/{$row->id}/restore")
            ->assertOk()
            ->assertJsonPath('dipulihkan.id', $row->id);

        $this->assertDatabaseHas('pengeluarans', ['id' => $row->id, 'deleted_at' => null]);
    }

    public function test_rate_limit_endpoint_ai(): void
    {
        config(['ai.providers.gemini.key' => 'fake-key', 'ai.providers.gemini.model' => 'gemini-2.5-flash-lite']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'transaksi' => [
                                            [
                                                'tipe' => 'keluar',
                                                'item' => 'Es teh',
                                                'nominal' => 4000,
                                                'kategori' => 'jajan_kopi',
                                                'dompet' => 'Tunai',
                                                'dompet_tujuan' => null,
                                                'tanggal' => '2026-12-30',
                                            ]
                                        ],
                                        'perlu_konfirmasi' => false,
                                        'catatan' => null,
                                    ]),
                                ]
                            ],
                        ],
                    ]
                ],
            ], 200),
        ]);

        $user = User::create(['name' => 'Rafa', 'email' => 'rafa@example.com', 'password' => 'password']);
        $this->actingAs($user);

        for ($i = 1; $i <= 20; $i++) {
            $this->postJson('/pengeluaran/chat', ['pesan' => 'es teh 4rb'])->assertOk();
        }

        $this->postJson('/pengeluaran/chat', ['pesan' => 'es teh 4rb'])->assertStatus(429);
    }

    public function test_ekspor_csv_dan_halaman_laporan_sesuai_filter(): void
    {
        $user = User::create(['name' => 'Rafa Alifky', 'email' => 'rafa@example.com', 'password' => 'password']);
        $tunai = $user->dompet()->where('nama', 'Tunai')->first();

        $user->pengeluaran()->create([
            'dompet_id' => $tunai->id,
            'tipe' => 'keluar',
            'item' => 'Ayam geprek sambal matah',
            'nominal' => 22000,
            'kategori' => KategoriPengeluaran::Makanan->value,
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $user->pengeluaran()->create([
            'dompet_id' => $tunai->id,
            'tipe' => 'keluar',
            'item' => 'Bensin motor',
            'nominal' => 30000,
            'kategori' => KategoriPengeluaran::JajanKopi->value,
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $this->actingAs($user);

        $csvRes = $this->get('/pengeluaran/ekspor-csv?periode=bulan_ini&kategori=makanan');
        $csvRes->assertOk();
        $csvContent = $csvRes->streamedContent();
        $this->assertStringContainsString('Ayam geprek sambal matah', $csvContent);
        $this->assertStringNotContainsString('Bensin motor', $csvContent);

        $printRes = $this->get('/pengeluaran/laporan?periode=bulan_ini&kategori=makanan');
        $printRes->assertOk()
            ->assertSee('Laporan Keuangan — KantongKu')
            ->assertSee('Ayam geprek sambal matah')
            ->assertDontSee('Bensin motor');
    }
    public function test_transaksi_rutin_otomatis_dicatat_saat_jatuh_tempo_dan_isolasi_user(): void
    {
        $userA = User::create(['name' => 'Rafa Alifky', 'email' => 'rafa@example.com', 'password' => 'password']);
        $userB = User::create(['name' => 'User Lain', 'email' => 'lain@example.com', 'password' => 'password']);

        $tunaiA = $userA->dompet()->where('nama', 'Tunai')->first();
        $tunaiA->update(['saldo_awal' => 1000000]);

        $this->actingAs($userA);

        $res = $this->postJson('/transaksi-rutin', [
            'tipe' => 'keluar',
            'item' => 'Bayar kos bulanan',
            'nominal' => 650000,
            'kategori' => KategoriPengeluaran::Lainnya->value,
            'dompet_id' => $tunaiA->id,
            'frekuensi' => 'bulanan',
            'tanggal_mulai' => now()->format('Y-m-d'),
        ])->assertCreated();

        $this->assertSame(1, $res->json('autoGenerated'));
        $this->assertSame(350000, $tunaiA->fresh()->hitungSaldo());
        $this->assertDatabaseHas('pengeluarans', [
            'user_id' => $userA->id,
            'item' => 'Bayar kos bulanan (Rutin)',
            'nominal' => 650000,
        ]);

        $rutinId = $res->json('rutin.0.id');

        // User B tidak boleh menjeda atau menghapus jadwal milik User A
        $this->actingAs($userB);
        $this->patchJson("/transaksi-rutin/{$rutinId}/toggle")->assertForbidden();
        $this->deleteJson("/transaksi-rutin/{$rutinId}")->assertForbidden();
    }
}
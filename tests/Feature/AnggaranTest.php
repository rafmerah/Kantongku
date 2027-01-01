<?php

namespace Tests\Feature;

use App\Enums\KategoriPengeluaran;
use App\Models\Anggaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AnggaranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->demoUser());
    }

    private function kategori(int $i = 0): string
    {
        return KategoriPengeluaran::values()[$i];
    }

    private function demoUser(): User
    {
        return User::firstOrCreate(
            ['email' => 'demo@doscom.org'],
            ['name' => 'Mahasiswa', 'password' => bcrypt('secret')]
        );
    }

    private function simpan(array $anggaran)
    {
        return $this->putJson('/anggaran', ['anggaran' => $anggaran]);
    }

    public function test_menyimpan_batas_baru(): void
    {
        $k = $this->kategori(0);

        $this->simpan([['kategori' => $k, 'batas' => 1500000]])
            ->assertOk()
            ->assertExactJson(['diperbarui' => [['kategori' => $k, 'batas' => 1500000]]]);

        $this->assertDatabaseHas('anggarans', [
            'user_id' => $this->demoUser()->id,
            'kategori' => $k,
            'batas' => 1500000,
        ]);
    }

    public function test_mengubah_batas_yang_sudah_ada_tanpa_membuat_baris_baru(): void
    {
        $k = $this->kategori(0);
        $user = $this->demoUser();
        Anggaran::create(['user_id' => $user->id, 'kategori' => $k, 'batas' => 100000]);

        $this->simpan([['kategori' => $k, 'batas' => 250000]])->assertOk();

        $this->assertSame(1, Anggaran::count());
        $this->assertDatabaseHas('anggarans', ['user_id' => $user->id, 'kategori' => $k, 'batas' => 250000]);
    }

    public function test_batas_null_menghapus_dan_kategori_lain_tidak_disentuh(): void
    {
        $a = $this->kategori(0);
        $b = $this->kategori(1);
        $user = $this->demoUser();
        Anggaran::create(['user_id' => $user->id, 'kategori' => $a, 'batas' => 100000]);
        Anggaran::create(['user_id' => $user->id, 'kategori' => $b, 'batas' => 200000]);

        $this->simpan([['kategori' => $a, 'batas' => null]])
            ->assertOk()
            ->assertExactJson(['diperbarui' => [['kategori' => $b, 'batas' => 200000]]]);

        $this->assertDatabaseMissing('anggarans', ['kategori' => $a]);
        $this->assertDatabaseHas('anggarans', ['kategori' => $b, 'batas' => 200000]);
    }

    public function test_batas_kosong_diperlakukan_sebagai_hapus(): void
    {
        $k = $this->kategori(0);
        Anggaran::create(['user_id' => $this->demoUser()->id, 'kategori' => $k, 'batas' => 100000]);

        $this->simpan([['kategori' => $k, 'batas' => '']])->assertOk();

        $this->assertDatabaseMissing('anggarans', ['kategori' => $k]);
    }

    public function test_anggaran_user_lain_tidak_tersentuh_dan_tidak_tampil(): void
    {
        $k = $this->kategori(0);
        $lain = User::create(['name' => 'Lain', 'email' => 'lain@example.com', 'password' => bcrypt('secret')]);
        Anggaran::create(['user_id' => $lain->id, 'kategori' => $k, 'batas' => 999000]);

        $this->simpan([['kategori' => $k, 'batas' => 1000]])
            ->assertOk()
            ->assertExactJson(['diperbarui' => [['kategori' => $k, 'batas' => 1000]]]);

        $this->assertDatabaseHas('anggarans', ['user_id' => $lain->id, 'kategori' => $k, 'batas' => 999000]);

        $this->simpan([['kategori' => $k, 'batas' => null]])->assertOk();
        $this->assertDatabaseHas('anggarans', ['user_id' => $lain->id, 'kategori' => $k]);
    }

    public function test_kategori_tidak_valid_ditolak(): void
    {
        $this->simpan([['kategori' => 'tidak-ada', 'batas' => 1000]])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['anggaran.0.kategori']);

        $this->assertSame(0, Anggaran::count());
    }

    #[DataProvider('batasTidakValid')]
    public function test_batas_di_luar_rentang_ditolak($batas): void
    {
        $this->simpan([['kategori' => $this->kategori(0), 'batas' => $batas]])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['anggaran.0.batas']);
    }

    public static function batasTidakValid(): array
    {
        return [
            'nol' => [0],
            'negatif' => [-5],
            'di atas maksimum' => [1000000001],
            'desimal' => [1500.5],
            'bukan angka' => ['abc'],
        ];
    }

    public function test_batas_tepat_di_ujung_rentang_diterima(): void
    {
        $this->simpan([
            ['kategori' => $this->kategori(0), 'batas' => 1],
            ['kategori' => $this->kategori(1), 'batas' => 1000000000],
        ])->assertOk();
    }

    public function test_kategori_duplikat_dalam_satu_request_ditolak(): void
    {
        $k = $this->kategori(0);

        $this->simpan([
            ['kategori' => $k, 'batas' => 1000],
            ['kategori' => $k, 'batas' => 2000],
        ])->assertStatus(422);

        $this->assertSame(0, Anggaran::count());
    }

    public function test_payload_kosong_ditolak(): void
    {
        $this->putJson('/anggaran', [])->assertStatus(422)->assertJsonValidationErrors(['anggaran']);
    }

    public function test_request_gagal_tidak_menyimpan_sebagian(): void
    {
        $this->simpan([
            ['kategori' => $this->kategori(0), 'batas' => 1000],
            ['kategori' => 'tidak-ada', 'batas' => 2000],
        ])->assertStatus(422);

        $this->assertSame(0, Anggaran::count());
    }

    public function test_halaman_utama_memuat_anggaran_data(): void
    {
        $k = $this->kategori(0);
        Anggaran::create(['user_id' => $this->demoUser()->id, 'kategori' => $k, 'batas' => 750000]);

        $this->get('/kantongku')
            ->assertOk()
            ->assertViewHas('anggaranData', [['kategori' => $k, 'batas' => 750000]]);
    }
}
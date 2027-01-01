<?php

namespace Tests\Feature;

use App\Services\ExpenseOutputValidator;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ExpenseOutputValidatorTest extends TestCase
{
    private function validData(array $override = []): array
    {
        return array_merge([
            'transaksi' => [
                ['item' => 'Warteg', 'nominal' => 15000, 'kategori' => 'makanan'],
                ['item' => 'Kopi', 'nominal' => 22000, 'kategori' => 'jajan_kopi'],
            ],
            'perlu_konfirmasi' => false,
            'catatan' => null,
        ], $override);
    }

    public function test_output_valid_lolos(): void
    {
        $hasil = (new ExpenseOutputValidator)->validate($this->validData());
        $this->assertCount(2, $hasil['transaksi']);
    }

    public function test_kategori_di_luar_daftar_ditolak(): void
    {
        $this->expectException(ValidationException::class);
        (new ExpenseOutputValidator)->validate($this->validData([
            'transaksi' => [['item' => 'Kopi', 'nominal' => 22000, 'kategori' => 'ngopi']],
        ]));
    }

    public function test_nominal_berupa_teks_ditolak(): void
    {
        $this->expectException(ValidationException::class);
        (new ExpenseOutputValidator)->validate($this->validData([
            'transaksi' => [['item' => 'Kopi', 'nominal' => '22rb', 'kategori' => 'jajan_kopi']],
        ]));
    }

    public function test_nominal_kosong_tanpa_konfirmasi_ditolak(): void
    {
        $this->expectException(ValidationException::class);
        (new ExpenseOutputValidator)->validate($this->validData([
            'transaksi' => [['item' => 'Pulsa', 'nominal' => null, 'kategori' => 'lainnya']],
            'perlu_konfirmasi' => false,
        ]));
    }

    public function test_nominal_kosong_dengan_konfirmasi_lolos(): void
    {
        $hasil = (new ExpenseOutputValidator)->validate($this->validData([
            'transaksi' => [['item' => 'Pulsa', 'nominal' => null, 'kategori' => 'lainnya']],
            'perlu_konfirmasi' => true,
        ]));
        $this->assertTrue($hasil['perlu_konfirmasi']);
    }

    public function test_tanpa_transaksi_wajib_ada_catatan(): void
    {
        $this->expectException(ValidationException::class);
        (new ExpenseOutputValidator)->validate($this->validData(['transaksi' => [], 'catatan' => null]));
    }
}

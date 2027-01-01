<?php

namespace Tests\Unit;

use App\Services\ExpenseOutputValidator;
use App\Services\ExpenseParserService;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ExpenseParserSlangTest extends TestCase
{
    #[DataProvider('contohSlangIndonesia')]
    public function test_konversi_nominal_slang_indonesia(string $input, int $expected): void
    {
        $this->assertSame($expected, ExpenseParserService::parseNominalSlang($input));
    }

    public static function contohSlangIndonesia(): array
    {
        return [
            'gopek' => ['gopek', 500],
            'seceng' => ['seceng', 1000],
            'goceng' => ['goceng', 5000],
            'ceban' => ['ceban', 10000],
            'noban' => ['noban', 20000],
            'gocap' => ['gocap', 50000],
            'cepek' => ['cepek', 100000],
            'sejuta' => ['sejuta', 1000000],
            'dua setengah juta koma' => ['2,5jt', 2500000],
            'dua setengah juta titik' => ['2.5 juta', 2500000],
            'lima belas ribu' => ['15rb', 15000],
        ];
    }

    public function test_parser_memvalidasi_transaksi_campuran_masuk_keluar_dan_kemarin(): void
    {
        config(['ai.providers.gemini.key' => 'fake-key', 'ai.providers.gemini.model' => 'gemini-2.5-flash-lite']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'transaksi' => [
                                    [
                                        'tipe' => 'masuk',
                                        'item' => 'Gajian',
                                        'nominal' => 2500000,
                                        'kategori' => 'lainnya',
                                        'dompet' => 'Rekening Bank',
                                        'tanggal' => '2026-12-29',
                                    ],
                                    [
                                        'tipe' => 'keluar',
                                        'item' => 'Gorengan',
                                        'nominal' => 5000,
                                        'kategori' => 'makanan',
                                        'dompet' => 'Tunai',
                                        'tanggal' => '2026-12-29',
                                    ],
                                ],
                                'perlu_konfirmasi' => false,
                                'catatan' => null,
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $service = new ExpenseParserService(new ExpenseOutputValidator);
        $hasil = $service->parse(
            'kemarin gajian 2,5jt masuk Rekening Bank, beli gorengan goceng tunai',
            ['Tunai', 'Rekening Bank'],
            '2026-12-30'
        );

        $this->assertCount(2, $hasil['transaksi']);
        $this->assertSame('masuk', $hasil['transaksi'][0]['tipe']);
        $this->assertSame(2500000, $hasil['transaksi'][0]['nominal']);
        $this->assertSame('2026-12-29', $hasil['transaksi'][0]['tanggal']);
        $this->assertSame('keluar', $hasil['transaksi'][1]['tipe']);
        $this->assertSame(5000, $hasil['transaksi'][1]['nominal']);
    }
}
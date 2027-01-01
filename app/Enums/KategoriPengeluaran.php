<?php

namespace App\Enums;

/**
 * Satu-satunya sumber kebenaran untuk kategori.
 * Dipakai di 3 tempat sekaligus: prompt (Context), skema JSON, dan Validator.
 * Kalau kategori ditambah, cukup ubah di sini.
 */
enum KategoriPengeluaran: string
{
    case Makanan = 'makanan';
    case JajanKopi = 'jajan_kopi';
    case Transportasi = 'transportasi';
    case KosTagihan = 'kos_tagihan';
    case Kuliah = 'kuliah';
    case Hiburan = 'hiburan';
    case Belanja = 'belanja';
    case Lainnya = 'lainnya';

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

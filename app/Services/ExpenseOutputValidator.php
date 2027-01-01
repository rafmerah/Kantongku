<?php

namespace App\Services;

use App\Enums\KategoriPengeluaran;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExpenseOutputValidator
{
    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws ValidationException
     */
    public function validate(array $data): array
    {
        if (isset($data['transaksi']) && is_array($data['transaksi'])) {
            foreach ($data['transaksi'] as $idx => $row) {
                if (is_array($row) && ! array_key_exists('tipe', $row)) {
                    $data['transaksi'][$idx]['tipe'] = 'keluar';
                }
                if (is_array($row) && ! array_key_exists('dompet', $row)) {
                    $data['transaksi'][$idx]['dompet'] = null;
                }
                if (is_array($row) && ! array_key_exists('dompet_tujuan', $row)) {
                    $data['transaksi'][$idx]['dompet_tujuan'] = null;
                }
                if (is_array($row) && ! array_key_exists('tanggal', $row)) {
                    $data['transaksi'][$idx]['tanggal'] = null;
                }
            }
        }

        $validator = Validator::make($data, [
            'transaksi' => ['present', 'array', 'max:10'],
            'transaksi.*.tipe' => ['required', Rule::in(['masuk', 'keluar', 'transfer'])],
            'transaksi.*.item' => ['required', 'string', 'max:100'],
            'transaksi.*.nominal' => ['nullable', 'integer', 'min:1', 'max:50000000'],
            'transaksi.*.kategori' => ['required', Rule::enum(KategoriPengeluaran::class)],
            'transaksi.*.dompet' => ['nullable', 'string', 'max:60'],
            'transaksi.*.dompet_tujuan' => ['nullable', 'string', 'max:60'],
            'transaksi.*.tanggal' => ['nullable', 'date_format:Y-m-d'],
            'perlu_konfirmasi' => ['required', 'boolean'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $validator->after(function ($v) use ($data) {
            if ($v->errors()->isNotEmpty() || ! is_array($data['transaksi'] ?? null)) {
                return;
            }

            $adaNominalKosong = collect($data['transaksi'])->contains(fn ($t) => ($t['nominal'] ?? null) === null);
            $perluKonfirmasi = filter_var($data['perlu_konfirmasi'], FILTER_VALIDATE_BOOLEAN);

            if ($adaNominalKosong && ! $perluKonfirmasi) {
                $v->errors()->add('perlu_konfirmasi', 'Harus true jika ada transaksi dengan nominal kosong.');
            }

            if (empty($data['transaksi']) && blank($data['catatan'] ?? null)) {
                $v->errors()->add('catatan', 'Wajib diisi jika tidak ada transaksi.');
            }
        });

        return $validator->validate();
    }
}
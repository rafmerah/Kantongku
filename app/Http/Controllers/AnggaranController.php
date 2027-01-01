<?php

namespace App\Http\Controllers;

use App\Enums\KategoriPengeluaran;
use App\Models\Anggaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnggaranController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'anggaran' => ['required', 'array', 'min:1'],
            'anggaran.*.kategori' => [
                'required',
                'string',
                'distinct',
                Rule::in(array_column(KategoriPengeluaran::cases(), 'value')),
            ],
            'anggaran.*.batas' => ['nullable', 'integer', 'min:1', 'max:1000000000'],
        ]);

        DB::transaction(function () use ($data, $user) {
            foreach ($data['anggaran'] as $row) {
                $batas = $row['batas'] ?? null;

                if ($batas === null) {
                    Anggaran::where('user_id', $user->id)
                        ->where('kategori', $row['kategori'])
                        ->delete();
                    continue;
                }

                Anggaran::updateOrCreate(
                    ['user_id' => $user->id, 'kategori' => $row['kategori']],
                    ['batas' => (int) $batas]
                );
            }
        });

        return response()->json(['diperbarui' => Anggaran::untukTampilan($user->id)]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Dompet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DompetController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:60',
                Rule::unique('dompets', 'nama')->where('user_id', $user->id),
            ],
            'saldo_awal' => ['nullable', 'integer', 'min:-1000000000', 'max:1000000000'],
            'ikon_warna' => ['nullable', Rule::in(['cat-1', 'cat-2', 'cat-3', 'cat-4', 'cat-5', 'cat-6', 'cat-7', 'cat-8'])],
        ]);

        $dompet = $user->dompet()->create([
            'nama' => trim($data['nama']),
            'saldo_awal' => (int) ($data['saldo_awal'] ?? 0),
            'ikon_warna' => $data['ikon_warna'] ?? 'cat-' . (($user->dompet()->count() % 8) + 1),
        ]);

        return response()->json([
            'disimpan' => $dompet,
            'dompetData' => Dompet::untukTampilan($user->id),
        ], 201);
    }

    public function update(Request $request, Dompet $dompet): JsonResponse
    {
        $user = $request->user();
        abort_unless((int) $dompet->user_id === (int) $user->id, 403, 'Tidak diizinkan mengubah dompet ini.');

        $data = $request->validate([
            'nama' => [
                'sometimes',
                'required',
                'string',
                'max:60',
                Rule::unique('dompets', 'nama')->where('user_id', $user->id)->ignore($dompet->id),
            ],
            'saldo_awal' => ['sometimes', 'required', 'integer', 'min:-1000000000', 'max:1000000000'],
            'ikon_warna' => ['sometimes', 'required', Rule::in(['cat-1', 'cat-2', 'cat-3', 'cat-4', 'cat-5', 'cat-6', 'cat-7', 'cat-8'])],
        ]);

        $dompet->update($data);

        return response()->json([
            'diperbarui' => $dompet->fresh(),
            'dompetData' => Dompet::untukTampilan($user->id),
        ]);
    }

    public function destroy(Request $request, Dompet $dompet): JsonResponse
    {
        $user = $request->user();
        abort_unless((int) $dompet->user_id === (int) $user->id, 403, 'Tidak diizinkan menghapus dompet ini.');

        if ($user->dompet()->count() <= 1) {
            return response()->json([
                'message' => 'Minimal harus ada satu dompet aktif.',
            ], 422);
        }

        $dompet->delete();

        return response()->json([
            'dihapus' => $dompet->id,
            'dompetData' => Dompet::untukTampilan($user->id),
        ]);
    }
}
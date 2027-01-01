<?php

use App\Ai\Agents\StudyCompanion;
use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\DompetController;
use App\Http\Controllers\ExpenseChatController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiRutinController;


require __DIR__ . '/auth.php';

// KantongKu (Dilindungi autentikasi per pengguna)
Route::middleware('auth')->group(function () {
    Route::get('/transaksi-rutin', [TransaksiRutinController::class, 'index'])->name('transaksi-rutin.index');
    Route::post('/transaksi-rutin', [TransaksiRutinController::class, 'store'])->name('transaksi-rutin.store');
    Route::patch('/transaksi-rutin/{transaksiRutin}/toggle', [TransaksiRutinController::class, 'toggle'])->name('transaksi-rutin.toggle');
    Route::delete('/transaksi-rutin/{transaksiRutin}', [TransaksiRutinController::class, 'destroy'])->name('transaksi-rutin.destroy');
    Route::get('/', [ExpenseChatController::class, 'index'])->name('kantongku');
    Route::get('/kantongku', [ExpenseChatController::class, 'index']);
Route::get('/pengeluaran/ekspor-csv', [LaporanController::class, 'exportCsv'])->name('pengeluaran.ekspor-csv');
    Route::get('/pengeluaran/laporan', [LaporanController::class, 'cetak'])->name('pengeluaran.laporan');
    Route::post('/pengeluaran/chat', [ExpenseChatController::class, 'store'])
        ->middleware('throttle:ai-parser')
        ->name('pengeluaran.chat');
    Route::post('/pengeluaran/tanya', [ExpenseChatController::class, 'tanya'])
        ->middleware('throttle:20,1')
        ->name('pengeluaran.tanya');
    Route::post('/pengeluaran/manual', [ExpenseChatController::class, 'storeManual'])->name('pengeluaran.manual');
    Route::patch('/pengeluaran/{pengeluaran}', [ExpenseChatController::class, 'update'])->name('pengeluaran.update');
    Route::delete('/pengeluaran/{pengeluaran}', [ExpenseChatController::class, 'destroy'])->name('pengeluaran.destroy');
    Route::post('/pengeluaran/{id}/restore', [ExpenseChatController::class, 'restore'])->name('pengeluaran.restore');

    Route::put('/anggaran', [AnggaranController::class, 'update'])->name('anggaran.update');

    Route::post('/dompet', [DompetController::class, 'store'])->name('dompet.store');
    Route::patch('/dompet/{dompet}', [DompetController::class, 'update'])->name('dompet.update');
    Route::delete('/dompet/{dompet}', [DompetController::class, 'destroy'])->name('dompet.destroy');
});

// StudyCompanion (latihan sebelumnya tetap disimpan)
Route::get('/chat', fn () => view('chat'));

Route::post('/chat', function (Request $request) {
    $request->validate([
        'prompt' => ['required', 'string', 'max:2000'],
    ]);

    $prompt = $request->input('prompt');

    try {
        $user = $request->user() ?? \App\Models\User::firstOrCreate(
            ['email' => 'demo@doscom.org'],
            ['name' => 'Mahasiswa', 'password' => bcrypt('secret')]
        );

        $conversationId = $request->input('conversation_id');
        $agent = new StudyCompanion;

        $response = $conversationId
            ? $agent->continue($conversationId, as: $user)->prompt($prompt)
            : $agent->forUser($user)->prompt($prompt);

        return response()->json([
            'response' => (string) $response,
            'conversation_id' => $response->conversationId,
        ]);
    } catch (Throwable $e) {
        report($e);

        return response()->json([
            'message' => 'Maaf, layanan AI sedang tidak dapat digunakan.',
        ], 503);
    }
});

Route::get('/chat/stream', function () {
    return (new StudyCompanion)->stream('Jelaskan apa itu Laravel.');
});
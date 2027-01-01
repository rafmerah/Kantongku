<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_rutins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dompet_id')->constrained('dompets')->cascadeOnDelete();
            $table->string('tipe', 16)->default('keluar'); // keluar | masuk
            $table->string('item', 120);
            $table->unsignedBigInteger('nominal');
            $table->string('kategori', 40);
            $table->string('frekuensi', 20)->default('bulanan'); // harian | mingguan | bulanan
            $table->date('tanggal_berikutnya');
            $table->date('terakhir_dieksekusi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'aktif', 'tanggal_berikutnya']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_rutins');
    }
};
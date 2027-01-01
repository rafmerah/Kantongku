<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dompets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama', 60);
            $table->bigInteger('saldo_awal')->default(0);
            $table->string('ikon_warna', 20)->default('cat-4');
            $table->timestamps();

            $table->unique(['user_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dompets');
    }
};
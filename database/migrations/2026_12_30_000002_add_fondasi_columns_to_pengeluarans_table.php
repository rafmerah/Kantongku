<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengeluarans', function (Blueprint $table) {
            $table->foreignId('dompet_id')->nullable()->after('user_id')->constrained('dompets')->nullOnDelete();
            $table->string('tipe', 10)->default('keluar')->after('dompet_id');
            $table->date('tanggal')->nullable()->after('kategori');
            $table->softDeletes();
        });

        DB::table('pengeluarans')
            ->whereNull('tanggal')
            ->update(['tanggal' => DB::raw('DATE(created_at)')]);
    }

    public function down(): void
    {
        Schema::table('pengeluarans', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropConstrainedForeignId('dompet_id');
            $table->dropColumn(['tipe', 'tanggal']);
        });
    }
};
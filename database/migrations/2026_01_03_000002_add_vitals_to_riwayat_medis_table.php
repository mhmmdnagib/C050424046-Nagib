<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('riwayat_medis', function (Blueprint $table) {
            $table->string('tekanan_darah')->nullable()->after('poli_id');
            $table->decimal('suhu_tubuh', 4, 1)->nullable()->after('tekanan_darah');
            $table->decimal('berat_badan', 5, 2)->nullable()->after('suhu_tubuh');
            $table->decimal('tinggi_badan', 5, 2)->nullable()->after('berat_badan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_medis', function (Blueprint $table) {
            $table->dropColumn(['tekanan_darah', 'suhu_tubuh', 'berat_badan', 'tinggi_badan']);
        });
    }
};

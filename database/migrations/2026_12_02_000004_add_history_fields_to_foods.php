<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->string('category')->default('Lainnya')->after('name');
            // Tanggal makanan selesai (dimakan / dibuang), dipakai halaman Riwayat
            $table->date('finished_at')->nullable()->after('remind_at');
        });

        DB::table('foods')->where('status', '!=', 'tersimpan')->update(['finished_at' => DB::raw('DATE(updated_at)')]);
    }

    public function down(): void
    {
        Schema::table('foods', fn (Blueprint $table) => $table->dropColumn(['category', 'finished_at']));
    }
};

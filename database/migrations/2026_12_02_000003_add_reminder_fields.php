<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->string('storage_location')->default('Lemari dapur')->after('quantity');
            // Diisi saat pengguna menekan "Ingatkan Nanti": makanan disembunyikan sampai tanggal ini
            $table->date('remind_at')->nullable()->after('expiry_date');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('reminder_enabled')->default(true)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('foods', fn (Blueprint $table) => $table->dropColumn(['storage_location', 'remind_at']));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('reminder_enabled'));
    }
};

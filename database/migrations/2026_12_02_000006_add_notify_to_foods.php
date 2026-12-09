<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // "Kirim Notifikasi" per makanan
        Schema::table('foods', fn (Blueprint $table) => $table->boolean('notify')->default(true)->after('remind_at'));
    }

    public function down(): void
    {
        Schema::table('foods', fn (Blueprint $table) => $table->dropColumn('notify'));
    }
};

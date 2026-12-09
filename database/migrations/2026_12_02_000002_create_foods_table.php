<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('quantity')->default(1);
            $table->date('expiry_date');
            // tersimpan = masih di stok, terselamatkan = sudah dikonsumsi, terbuang = kadaluwarsa/dibuang
            $table->enum('status', ['tersimpan', 'terselamatkan', 'terbuang'])->default('tersimpan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foods');
    }
};

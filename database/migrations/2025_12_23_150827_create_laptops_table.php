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
        Schema::create('laptops', function (Blueprint $table) {
        $table->id();
        $table->string('kode_laptop')->unique();
        $table->string('merk');
        $table->string('tipe');
        $table->text('spesifikasi')->nullable();
        $table->string('kondisi')->default('baik');
        $table->enum('status', ['tersedia', 'dipinjam'])->default('tersedia');
        $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laptops');
    }
};

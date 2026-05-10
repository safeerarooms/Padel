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
    Schema::create('courts', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Contoh: Emerald Court
        $table->string('type'); // Contoh: indoor premium (untuk filter JS kamu)
        $table->integer('price'); // Contoh: 250000
        $table->decimal('rating', 3, 1)->default(0); // Contoh: 4.9
        $table->text('description')->nullable(); // Contoh: Indoor · Panoramic Deck
        $table->string('image_class')->nullable(); // Contoh: img-emerald, img-gold, dll
        $table->string('grid_class')->default('card-wide'); // Tambahan: buat ngatur ukuran kartu (featured, wide, dll)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courts');
    }
};

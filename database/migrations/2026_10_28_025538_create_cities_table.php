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
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('province_id')->constrained('provinces')->restrictOnDelete();
            $table->string('code', 4)->unique();
            $table->enum('type', ['kabupaten', 'kota']);
            $table->string('name', 100);
            $table->timestamps();

            // Nama + jenis tidak boleh ganda dalam satu provinsi
            $table->unique(['province_id', 'type', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};

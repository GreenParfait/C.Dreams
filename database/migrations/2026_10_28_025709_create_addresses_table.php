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
        Schema::create('addresses', function (Blueprint $table) {
        $table->id();
        $table->uuid('uuid')->unique();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('province_id')->constrained();
        $table->foreignId('city_id')->constrained();
        $table->foreignId('district_id')->constrained();
        $table->foreignId('village_id')->nullable()->constrained();
        $table->string('label'); // Rumah, Kantor
        $table->string('recipient_name');
        $table->string('phone');
        $table->text('street');
        $table->string('postal_code');
        $table->boolean('is_default')->default(false);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};

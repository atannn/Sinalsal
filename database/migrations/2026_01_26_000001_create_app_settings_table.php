<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name')->default('Sinalsal');
            $table->string('store_tagline')->default('Solusi panel surya untuk rumah dan bisnis');
            $table->text('store_address')->default('Jl. Wiguna Selatan XIV/88');
            $table->string('support_email')->default('cv.sinalsal@gmail.com');
            $table->string('support_phone')->default('+62 858-5624-1903');
            $table->string('operating_hours')->default('Senin - Sabtu, 08:00 - 17:00');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};

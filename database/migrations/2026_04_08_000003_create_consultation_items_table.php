<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->cascadeOnDelete();
            $table->string('device_name', 150);
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedInteger('power_watt');
            $table->decimal('usage_hour_per_day', 5, 2);
            $table->decimal('daily_energy_wh', 14, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_items');
    }
};

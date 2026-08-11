<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('consultation_code', 40)->unique();
            $table->enum('installation_type', ['on_grid', 'off_grid'])->index();
            $table->enum('status', ['draft', 'calculated', 'recommended', 'contacted', 'completed', 'cancelled'])
                ->default('recommended')
                ->index();
            $table->enum('placement_type', ['atap', 'lahan'])->nullable();
            $table->decimal('available_area_m2', 10, 2)->nullable();
            $table->unsignedInteger('pln_power_va')->nullable();
            $table->decimal('monthly_bill_rp', 14, 2)->nullable();
            $table->decimal('target_savings_percent', 5, 2)->nullable();
            $table->decimal('total_daily_energy_wh', 14, 2)->nullable();
            $table->decimal('required_kwp', 10, 3)->nullable();
            $table->decimal('required_inverter_kw', 10, 3)->nullable();
            $table->decimal('required_battery_ah', 12, 2)->nullable();
            $table->decimal('required_area_m2', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};

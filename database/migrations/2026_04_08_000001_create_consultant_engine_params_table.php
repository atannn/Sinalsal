<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultant_engine_params', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 120);
            $table->decimal('value_decimal', 14, 4);
            $table->string('unit', 30)->nullable();
            $table->enum('applies_to', ['all', 'on_grid', 'off_grid'])->default('all');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        DB::table('consultant_engine_params')->upsert([
            [
                'code' => 'PSH',
                'name' => 'Peak Sun Hour',
                'value_decimal' => 4.2000,
                'unit' => 'hour/day',
                'applies_to' => 'all',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'PLN_TARIFF',
                'name' => 'Tarif PLN',
                'value_decimal' => 1700.0000,
                'unit' => 'Rp/kWh',
                'applies_to' => 'on_grid',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'REGULATION_FACTOR',
                'name' => 'Faktor Batas Regulasi',
                'value_decimal' => 1.0000,
                'unit' => 'ratio',
                'applies_to' => 'on_grid',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'ROOF_AREA_PER_KWP',
                'name' => 'Kebutuhan Luas Atap per kWp',
                'value_decimal' => 9.1000,
                'unit' => 'm2/kWp',
                'applies_to' => 'all',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'SYSTEM_EFFICIENCY',
                'name' => 'Efisiensi Sistem',
                'value_decimal' => 0.7000,
                'unit' => 'ratio',
                'applies_to' => 'off_grid',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'DOD',
                'name' => 'Depth of Discharge',
                'value_decimal' => 0.6500,
                'unit' => 'ratio',
                'applies_to' => 'off_grid',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'AUTONOMY_DAYS',
                'name' => 'Autonomy Days',
                'value_decimal' => 3.0000,
                'unit' => 'day',
                'applies_to' => 'off_grid',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'SYSTEM_VOLTAGE',
                'name' => 'Tegangan Sistem',
                'value_decimal' => 12.0000,
                'unit' => 'V',
                'applies_to' => 'off_grid',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['code'], ['name', 'value_decimal', 'unit', 'applies_to', 'is_active', 'updated_at']);
    }

    public function down(): void
    {
        Schema::dropIfExists('consultant_engine_params');
    }
};

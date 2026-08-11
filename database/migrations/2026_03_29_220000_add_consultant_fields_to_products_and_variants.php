<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('product_type', ['paket', 'non_paket'])
                ->default('non_paket')
                ->after('status');
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->enum('installation_type', ['on_grid', 'off_grid'])->nullable()->after('wattage');
            $table->decimal('nominal_kwp', 10, 3)->nullable()->after('installation_type');
            $table->decimal('inverter_kw', 10, 3)->nullable()->after('nominal_kwp');
            $table->decimal('battery_ah', 12, 2)->nullable()->after('inverter_kw');
            $table->decimal('roof_area_m2', 10, 2)->nullable()->after('battery_ah');
            $table->boolean('is_consultant_ready')->default(false)->after('roof_area_m2');
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn([
                'installation_type',
                'nominal_kwp',
                'inverter_kw',
                'battery_ah',
                'roof_area_m2',
                'is_consultant_ready',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('product_type');
        });
    }
};

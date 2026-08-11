<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_product_variant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->string('product_name_snapshot');
            $table->string('variant_info_snapshot')->nullable();
            $table->enum('installation_type_snapshot', ['on_grid', 'off_grid'])->nullable();
            $table->decimal('nominal_kwp_snapshot', 10, 3)->nullable();
            $table->decimal('inverter_kw_snapshot', 10, 3)->nullable();
            $table->decimal('battery_ah_snapshot', 12, 2)->nullable();
            $table->decimal('roof_area_m2_snapshot', 10, 2)->nullable();
            $table->decimal('price_snapshot', 15, 2)->default(0);
            $table->decimal('estimated_savings_percent', 5, 2)->nullable();
            $table->decimal('score_total', 6, 2)->default(0);
            $table->decimal('score_kwp', 6, 2)->nullable();
            $table->decimal('score_inverter', 6, 2)->nullable();
            $table->decimal('score_battery', 6, 2)->nullable();
            $table->decimal('score_area', 6, 2)->nullable();
            $table->decimal('score_savings', 6, 2)->nullable();
            $table->unsignedInteger('rank_order')->default(1);
            $table->boolean('is_selected')->default(false);
            $table->timestamps();

            $table->unique(['consultation_id', 'product_variant_id'], 'consultation_variant_unique');
            $table->unique(['consultation_id', 'rank_order'], 'consultation_rank_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_product_variant');
    }
};

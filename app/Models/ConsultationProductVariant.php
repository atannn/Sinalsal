<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationProductVariant extends Model
{
    use HasFactory;

    protected $table = 'consultation_product_variant';

    protected $fillable = [
        'consultation_id',
        'product_variant_id',
        'product_name_snapshot',
        'variant_info_snapshot',
        'installation_type_snapshot',
        'nominal_kwp_snapshot',
        'inverter_kw_snapshot',
        'battery_ah_snapshot',
        'roof_area_m2_snapshot',
        'price_snapshot',
        'estimated_savings_percent',
        'score_total',
        'score_kwp',
        'score_inverter',
        'score_battery',
        'score_area',
        'score_savings',
        'rank_order',
        'is_selected',
    ];

    protected $casts = [
        'nominal_kwp_snapshot' => 'decimal:3',
        'inverter_kw_snapshot' => 'decimal:3',
        'battery_ah_snapshot' => 'decimal:2',
        'roof_area_m2_snapshot' => 'decimal:2',
        'price_snapshot' => 'decimal:2',
        'estimated_savings_percent' => 'decimal:2',
        'score_total' => 'decimal:2',
        'score_kwp' => 'decimal:2',
        'score_inverter' => 'decimal:2',
        'score_battery' => 'decimal:2',
        'score_area' => 'decimal:2',
        'score_savings' => 'decimal:2',
        'is_selected' => 'boolean',
    ];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class)->withDefault();
    }
}

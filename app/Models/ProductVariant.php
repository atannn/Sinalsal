<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'voltage',
        'wattage',
        'installation_type',
        'nominal_kwp',
        'inverter_kw',
        'battery_ah',
        'roof_area_m2',
        'is_consultant_ready',
        'price',
        'stock',
    ];

    protected $casts = [
        'nominal_kwp' => 'decimal:3',
        'inverter_kw' => 'decimal:3',
        'battery_ah' => 'decimal:2',
        'roof_area_m2' => 'decimal:2',
        'is_consultant_ready' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function consultationRecommendations(): HasMany
    {
        return $this->hasMany(ConsultationProductVariant::class);
    }
}

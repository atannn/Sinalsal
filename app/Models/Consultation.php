<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'consultation_code',
        'installation_type',
        'status',
        'placement_type',
        'available_area_m2',
        'pln_power_va',
        'monthly_bill_rp',
        'target_savings_percent',
        'total_daily_energy_wh',
        'required_kwp',
        'required_inverter_kw',
        'required_battery_ah',
        'required_area_m2',
    ];

    protected $casts = [
        'available_area_m2' => 'decimal:2',
        'monthly_bill_rp' => 'decimal:2',
        'target_savings_percent' => 'decimal:2',
        'total_daily_energy_wh' => 'decimal:2',
        'required_kwp' => 'decimal:3',
        'required_inverter_kw' => 'decimal:3',
        'required_battery_ah' => 'decimal:2',
        'required_area_m2' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ConsultationItem::class);
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(ConsultationProductVariant::class)->orderBy('rank_order');
    }
}

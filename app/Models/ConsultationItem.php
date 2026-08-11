<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'device_name',
        'quantity',
        'power_watt',
        'usage_hour_per_day',
        'daily_energy_wh',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'power_watt' => 'integer',
        'usage_hour_per_day' => 'decimal:2',
        'daily_energy_wh' => 'decimal:2',
    ];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }
}

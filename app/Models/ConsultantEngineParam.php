<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultantEngineParam extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'value_decimal',
        'unit',
        'applies_to',
        'is_active',
    ];

    protected $casts = [
        'value_decimal' => 'decimal:4',
        'is_active' => 'boolean',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'midtrans_transaction_id',
        'payment_type',
        'gross_amount',
        'transaction_status',
        'fraud_status',
        'pdf_url',
        'payment_time',
    ];

    protected $casts = [
        'gross_amount' => 'decimal:2',
        'payment_time' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

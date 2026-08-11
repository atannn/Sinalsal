<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('midtrans_transaction_id')->index();
            $table->string('payment_type');
            $table->decimal('gross_amount', 15, 2);
            $table->string('transaction_status');
            $table->string('fraud_status')->nullable();
            $table->string('pdf_url')->nullable();
            $table->timestamp('payment_time')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

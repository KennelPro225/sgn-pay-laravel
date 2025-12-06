<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_reference', 100)->unique('uq_transaction_reference');
            $table->foreignId('app_api_key_id')->constrained('app_api_keys')->restrictOnDelete();
            $table->string('sender_account', 100);
            $table->string('receiver_account', 100);
            $table->string('payment_provider', 50);
            $table->string('currency', 10);
            $table->decimal('fees', 15, 2);
            $table->decimal('amount', 15, 2);
            $table->decimal('net_amount', 15, 2);
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

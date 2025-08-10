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
        Schema::create('order_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->enum('payment_method', ['midtrans', 'manual', 'cod']);
            $table->enum('status', ['pending', 'paid', 'failed', 'expired', 'cancelled','waiting_confirmation','cod'])->default('pending');
            $table->decimal('amount', 15, 2);
            $table->string('transaction_id')->nullable(); // Midtrans transaction ID
            $table->string('payment_type')->nullable(); // bank_transfer, credit_card, etc.
            $table->foreignId('bank_account_id')->nullable()->constrained(); // For manual payments
            $table->string('proof_of_payment')->nullable(); // Upload file for manual payments
            $table->json('payment_data')->nullable(); // Store additional payment info
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_payments');
    }
};

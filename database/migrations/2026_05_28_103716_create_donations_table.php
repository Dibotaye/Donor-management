<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('donor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->decimal('amount_usd', 15, 2)->nullable(); // normalized amount
            $table->decimal('exchange_rate', 10, 6)->default(1);
            $table->enum('type', ['one_time', 'recurring', 'in_kind', 'pledge_payment'])->default('one_time');
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded', 'cancelled'])->default('pending');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'credit_card', 'mobile_money', 'cheque', 'online', 'other'])->default('cash');
            $table->string('transaction_id')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('gift_aid')->default(false);
            $table->text('notes')->nullable();
            $table->string('receipt_number')->nullable();
            $table->timestamp('receipt_sent_at')->nullable();
            $table->date('donation_date');
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};

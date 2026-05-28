<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pledges', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('donor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->enum('frequency', ['one_time', 'weekly', 'monthly', 'quarterly', 'annually'])->default('one_time');
            $table->enum('status', ['pending', 'active', 'partially_paid', 'fulfilled', 'cancelled', 'overdue'])->default('pending');
            $table->date('pledge_date');
            $table->date('due_date')->nullable();
            $table->date('fulfilled_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pledges');
    }
};

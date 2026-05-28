<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique()->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->enum('type', ['individual', 'corporate', 'foundation'])->default('individual');
            $table->enum('category', ['regular', 'recurring', 'vip', 'major'])->default('regular');
            $table->enum('status', ['new', 'active', 'inactive', 'lapsed'])->default('new');
            $table->string('organization')->nullable();
            $table->string('preferred_channel', 50)->default('email'); // email, sms, both
            $table->json('interests')->nullable();
            $table->integer('engagement_score')->default(0);
            $table->decimal('total_donated', 15, 2)->default(0);
            $table->date('first_donation_date')->nullable();
            $table->date('last_donation_date')->nullable();
            $table->string('tax_id')->nullable();
            $table->boolean('gift_aid_eligible')->default(false);
            $table->text('notes')->nullable();
            $table->string('avatar')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};

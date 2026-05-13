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
        Schema::create('subscriptions', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
    $table->foreignUuid('plan_id')->constrained();
    $table->string('status');
    $table->string('billing_cycle');
    $table->string('payment_provider')->nullable();
    $table->string('provider_subscription_id')->nullable();
    $table->dateTime('current_period_start');
    $table->dateTime('current_period_end');
    $table->timestamp('cancelled_at')->nullable();
    $table->timestamps();
    $table->index(['tenant_id', 'status']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};

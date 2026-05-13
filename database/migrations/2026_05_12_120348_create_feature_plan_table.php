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
        Schema::create('feature_plan', function (Blueprint $table) {
    $table->foreignUuid('feature_id')->constrained();
    $table->foreignUuid('plan_id')->constrained();
    $table->json('config')->nullable();
    $table->primary(['feature_id', 'plan_id']);
    $table->timestamps(); // ✅ add this
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feature_plan');
    }
};

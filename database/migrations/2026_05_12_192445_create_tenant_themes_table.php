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
        Schema::create('tenant_themes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('palette_id')->constrained('theme_palettes');
            $table->foreignUuid('font_id')->constrained('theme_fonts');
 
            // Nullable — only available on plans that allow custom accent override
            // Stored as hex, overrides the palette's color-primary token for this tenant
            $table->string('custom_accent')->nullable();
 
            $table->timestamps();
 
            // One theme record per tenant
            $table->unique('tenant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenant_themes');
    }
};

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
        // This avoids having to rebuild CSS files when themes change
        Schema::create('theme_palette_tokens', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('palette_id')->constrained('theme_palettes')->cascadeOnDelete();
 
            // The CSS custom property name without the -- prefix
            // e.g. "color-primary", "color-surface", "color-text-muted"
            $table->string('token');
 
            $table->string('light_value');                // hex value for light mode
            $table->string('dark_value');                 // hex value for dark mode
            $table->string('label')->nullable();          // human-readable label for the UI picker
            $table->integer('sort_order')->default(0);
 
            $table->timestamps();
 
            $table->unique(['palette_id', 'token']);
            $table->index('palette_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_palette_tokens');
    }
};

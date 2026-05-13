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
        Schema::create('theme_fonts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');                        // e.g. "Plus Jakarta + Inter"
            $table->string('slug')->unique();
            $table->string('heading_font');                // e.g. "Plus Jakarta Sans"
            $table->string('body_font');                   // e.g. "Inter"
 
            // Full Google Fonts embed URL for both fonts combined
            // e.g. https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@...
            $table->text('google_fonts_url');
 
            // CSS font-family stacks for heading and body
            $table->string('heading_stack');               // e.g. "'Plus Jakarta Sans', sans-serif"
            $table->string('body_stack');                  // e.g. "'Inter', sans-serif"
 
            $table->boolean('is_active')->default(true);
            $table->boolean('is_platform_default')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_fonts');
    }
};

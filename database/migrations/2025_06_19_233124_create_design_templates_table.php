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
        Schema::create('design_templates', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // 'classic_activity', 'modern_hotel'
            $table->string('name'); // 'Design Classique Activités'
            $table->text('description')->nullable();
            $table->string('preview_image')->nullable();
            $table->string('category')->nullable(); // 'activites', 'hotels', 'restaurants', etc.
            $table->decimal('price_modifier', 8, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->json('config')->nullable(); // CSS, couleurs, fonts
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('design_templates');
    }
};

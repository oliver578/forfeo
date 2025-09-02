<?php

use App\Models\Parameter;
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
        Schema::create('parameters', function (Blueprint $table) {
            $table->id();
            $table->longText('about_text')->nullable();
            $table->longText('careers_text')->nullable();
            $table->longText('terms_text')->nullable();
            $table->longText('privacy_text')->nullable();
            $table->string('logo')->nullable();
            $table->string('footer_logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('banner_image1')->nullable();
            $table->string('banner_image2')->nullable();
            $table->string('banner_image3')->nullable();
            $table->string('pages_image')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_address')->nullable();
            $table->string('x_social')->nullable();
            $table->string('facebook_social')->nullable();
            $table->string('instagram_social')->nullable();
            $table->string('linkedin_social')->nullable();
            $table->string('youtube_social')->nullable();
            $table->string('tiktok_social')->nullable();
            $table->string('whatsapp_social')->nullable();
            $table->timestamps();
        });
        Parameter::query()->create();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parameters');
    }
};

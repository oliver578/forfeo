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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->double('monthly_price');
            $table->double('yearly_price');
            $table->boolean('is_popular')->default(false);
            $table->string('stripe_price_id')->nullable();
            $table->decimal('commission_rate', 5, 2)->default(15); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans', function (Blueprint $table) {
            $table->dropColumn('stripe_price_id');
            $table->dropColumn('commission_rate');
        });

    }
};

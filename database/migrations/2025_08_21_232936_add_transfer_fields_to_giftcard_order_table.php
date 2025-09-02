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
        Schema::table('giftcard_order', function (Blueprint $table) {
            
            $table->string('transfer_status')->nullable()->after('price'); // pending, completed, failed
            $table->string('transfer_id')->nullable()->after('transfer_status'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('giftcard_order', function (Blueprint $table) {
            
            $table->dropColumn(['transfer_status', 'transfer_id']);
        });
    }
};

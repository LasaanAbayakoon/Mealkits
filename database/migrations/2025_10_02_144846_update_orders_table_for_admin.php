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
        Schema::table('orders', function (Blueprint $table) {
            // Add missing columns for admin functionality
            $table->timestamp('updated_at')->nullable()->after('created_at');
            $table->string('phone')->nullable()->after('email');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->string('postal_code')->nullable()->after('state');
            $table->string('country')->nullable()->after('postal_code');
            $table->string('status')->default('pending')->after('total');
            
            // Rename total to total_amount for consistency
            $table->renameColumn('total', 'total_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['updated_at', 'phone', 'city', 'state', 'postal_code', 'country', 'status']);
            $table->renameColumn('total_amount', 'total');
        });
    }
};

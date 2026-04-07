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
        Schema::table('properties', function (Blueprint $table) {
            // Add indexes for frequently queried columns
            $table->index('status');
            $table->index('listing_type');
            $table->index('type');
            $table->index('location');
            $table->index('created_at');
            
            // Add composite indexes for common query combinations
            $table->index(['status', 'listing_type']);
            $table->index(['status', 'type']);
            $table->index(['listing_type', 'type']);
            
            // Add indexes for price columns
            $table->index('booking_price');
            $table->index('rental_price');
            $table->index('purchase_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Remove all added indexes
            $table->dropIndex(['status']);
            $table->dropIndex(['listing_type']);
            $table->dropIndex(['type']);
            $table->dropIndex(['location']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['status', 'listing_type']);
            $table->dropIndex(['status', 'type']);
            $table->dropIndex(['listing_type', 'type']);
            $table->dropIndex(['booking_price']);
            $table->dropIndex(['rental_price']);
            $table->dropIndex(['purchase_price']);
        });
    }
};

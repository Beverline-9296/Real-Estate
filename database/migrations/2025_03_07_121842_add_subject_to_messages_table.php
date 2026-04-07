<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('type')->after('location'); // e.g., 'apartment'
            $table->enum('listing_type', ['booking', 'purchase', 'rental'])
                  ->default('purchase')
                  ->after('type');
            $table->integer('bedrooms')->nullable()->after('status');
            $table->integer('bathrooms')->nullable()->after('bedrooms');
            $table->decimal('area', 10, 2)->nullable()->after('bathrooms');
            $table->integer('parking')->nullable()->after('area');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['type', 'listing_type', 'bedrooms', 'bathrooms', 'area', 'parking']);
        });
    }
};
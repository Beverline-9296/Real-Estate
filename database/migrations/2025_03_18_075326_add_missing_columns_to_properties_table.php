<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Add missing columns if they don’t exist
            if (!Schema::hasColumn('properties', 'type')) {
                $table->string('type')->nullable()->after('location');
            }
            if (!Schema::hasColumn('properties', 'bedrooms')) {
                $table->integer('bedrooms')->nullable()->after('type');
            }
            if (!Schema::hasColumn('properties', 'bathrooms')) {
                $table->integer('bathrooms')->nullable()->after('bedrooms');
            }
            if (!Schema::hasColumn('properties', 'area')) {
                $table->decimal('area', 10, 2)->nullable()->after('bathrooms');
            }
            if (!Schema::hasColumn('properties', 'parking')) {
                $table->integer('parking')->nullable()->after('area');
            }
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['type', 'bedrooms', 'bathrooms', 'area', 'parking']);
        });
    }
};
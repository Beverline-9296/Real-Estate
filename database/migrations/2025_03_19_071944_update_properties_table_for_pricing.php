<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->decimal('booking_price', 18, 2)->nullable()->after('description');
            $table->decimal('rental_price', 18, 2)->nullable()->after('booking_price');
            $table->decimal('purchase_price', 18, 2)->nullable()->after('rental_price');
            $table->dropColumn('price'); // Remove if exists
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->decimal('price', 18, 2)->after('description');
            $table->dropColumn(['booking_price', 'rental_price', 'purchase_price']);
        });
    }
};
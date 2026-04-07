<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->enum('order_type', ['booking', 'rental', 'purchase']);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('lease_duration')->nullable();
            $table->decimal('total_amount', 18, 8);
            $table->string('status')->default('pending');
            $table->string('document')->nullable();
            $table->boolean('customer_signed')->default(false);
            $table->boolean('admin_signed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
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
            $table->string('order_code', 30)->unique();
            $table->string('order_type', 20)->default('dine_in'); // dine_in, pickup, delivery
            $table->string('table_number', 20)->nullable();
            $table->string('customer_name', 120);
            $table->string('customer_phone', 30)->nullable();
            $table->text('delivery_address')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('total_amount')->default(0);
            $table->string('status', 20)->default('pending'); // pending, preparing, ready, completed, cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

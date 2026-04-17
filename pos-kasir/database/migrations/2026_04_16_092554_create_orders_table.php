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
        Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
        $table->string('order_number')->unique();
        $table->decimal('total_amount', 12, 2);
        $table->decimal('tendered_amount', 12, 2)->nullable()->comment('Uang yang dibayarkan pelanggan');
        $table->decimal('change_amount', 12, 2)->nullable()->comment('Kembalian pelanggan');
        $table->string('payment_method')->nullable();
        $table->enum('status', ['success', 'pending', 'cancelled'])->default('pending');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

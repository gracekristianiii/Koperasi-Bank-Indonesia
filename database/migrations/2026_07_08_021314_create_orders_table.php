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

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Informasi Customer
            $table->string('customer_name');

            $table->string('phone');

            $table->text('address');

            $table->text('notes')->nullable();

            // Pembayaran
            $table->string('payment_method')
                ->default('Cash');

            // Total Pesanan
            $table->decimal('total', 12, 2);

            // Status Pesanan
            $table->enum('status', [
                'pending',
                'processing',
                'ready',
                'completed',
                'cancelled'
            ])->default('pending');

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

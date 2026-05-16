<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_id')->nullable(); // ID dari Xendit
            $table->string('external_id')->unique(); // ID referensi unik pesanan kita
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_status')->default('PENDING'); // PENDING, PAID, EXPIRED
            $table->string('payment_method')->nullable();
            $table->text('checkout_link')->nullable();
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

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
            $table->bigInteger('user_id')->unsigned()->nullable();
            // $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete() - alternatív megoldás
            $table->enum('status', ['pending', 'timeout', 'completed', 'canceled'])->default('pending');
            $table->string('payment_method'); // Fizetési mód
            $table->string('shipment_method'); // Szállítási mód
            // Számlázási adatok
            $table->string('billing_name');
            $table->string('billing_address');
            $table->string('billing_phone');
            $table->string('billing_email');
            // Szállítási adatok
            $table->string('shipping_name');
            $table->string('shipping_address');
            $table->string('shipping_phone');
            $table->string('shipping_email');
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

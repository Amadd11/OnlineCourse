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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('booking_trx_id'); // Booking transaction ID
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Related user
            $table->foreignId('pricing_id')->constrained()->onDelete('cascade'); // Related pricing
            $table->unsignedInteger('sub_total_amount'); // Subtotal
            $table->unsignedInteger('grand_total_amount'); // Grand total
            $table->unsignedInteger('total_tax_amount'); // Total tax
            $table->boolean('is_paid'); // Payment status
            $table->string('payment_type'); // Payment type
            $table->string('proof')->nullable(); // Optional proof of payment
            $table->date('started_at');
            $table->date('ended_at');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

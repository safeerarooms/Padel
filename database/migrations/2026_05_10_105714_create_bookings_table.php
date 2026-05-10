<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->string('transaction_id')->unique();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('court_name');
        $table->string('court_image');
        $table->date('booking_date');
        $table->string('time_slot');
        $table->string('payment_method');
        $table->integer('total_price');
        $table->enum('status', ['Waiting', 'Finished', 'Canceled'])->default('Waiting');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

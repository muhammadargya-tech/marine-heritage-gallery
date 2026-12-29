<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('institution')->nullable();
            $table->date('booking_date');
            $table->string('start_time');
            $table->string('end_time');
            $table->unsignedInteger('participants')->default(1);
            $table->text('purpose')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->index(['booking_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_bookings');
    }
};

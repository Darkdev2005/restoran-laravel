<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name'); // Foydalanuvchi ismi
            $table->string('email')->nullable(); // Elektron pochta
            $table->dateTime('reservation_time'); // Bron qilingan vaqt
            $table->integer('guest_count')->default(1); // Odamlar soni
            $table->text('special_request')->nullable(); // Maxsus so‘rov
            $table->enum('status', ['pending', 'confirmed', 'canceled'])->default('pending'); // Holat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};



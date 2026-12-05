<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_requests', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name', 120);
            $table->string('phone', 40);
            $table->string('cottage', 160)->nullable();
            $table->date('arrival_date');
            $table->date('departure_date');
            $table->text('comment')->nullable();
            $table->string('status', 32)->default('pending_review');
            $table->timestamps();

            $table->index(['status', 'arrival_date', 'departure_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_requests');
    }
};

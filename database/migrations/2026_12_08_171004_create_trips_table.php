<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('bus_name');
            $table->string('origin');
            $table->string('destination');
            $table->date('travel_date');
            $table->time('departure_time');
            $table->time('arrival_time')->nullable();
            $table->decimal('fare', 10, 2);
            $table->unsignedInteger('total_seats')->default(40);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};

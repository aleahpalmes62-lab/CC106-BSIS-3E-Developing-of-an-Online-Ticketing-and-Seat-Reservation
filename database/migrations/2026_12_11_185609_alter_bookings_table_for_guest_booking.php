<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();

            $table->string('passenger_name')->after('trip_id');
            $table->string('passenger_email')->nullable()->after('passenger_name');
            $table->string('passenger_phone')->after('passenger_email');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'passenger_name',
                'passenger_email',
                'passenger_phone',
            ]);

            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
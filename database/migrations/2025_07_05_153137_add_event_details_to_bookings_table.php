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
        Schema::table('bookings', function (Blueprint $table) {
            $table->date('item_delivery_date')->nullable()->after('delivery_location');
            $table->time('event_start_time')->nullable()->after('item_delivery_date');
            $table->time('event_end_time')->nullable()->after('event_start_time');
            $table->string('event_purpose')->nullable()->after('event_end_time');
            $table->string('phone_no')->nullable()->after('event_purpose');
            $table->string('address')->nullable()->after('phone_no');
            $table->string('email')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'item_delivery_date',
                'event_start_time',
                'event_end_time',
                'event_purpose',
                'phone_no',
                'address',
                'email'
            ]);
        });
    }
};
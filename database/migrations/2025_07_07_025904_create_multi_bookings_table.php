<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMultiBookingsTable extends Migration
{
    public function up()
    {
        Schema::create('multi_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('item_delivery_date')->nullable();
            $table->time('event_start_time')->nullable();
            $table->time('event_end_time')->nullable();
            $table->integer('guest_count');
            $table->text('special_requests')->nullable();
            $table->decimal('total_price', 10, 2);
            $table->string('status')->default('pending');
            $table->string('invoice_path')->nullable();
            $table->string('delivery_location')->nullable();
            $table->decimal('logistics_fee', 8, 2)->nullable();
            $table->decimal('handling_fee', 8, 2)->nullable();
            $table->decimal('caution_fee', 8, 2)->nullable();
            $table->string('event_purpose')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('address')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::create('multi_booking_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('multi_booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('item_id')->constrained()->onDelete('restrict');
            $table->string('name');
            $table->string('location');
            $table->decimal('price_per_day', 8, 2);
            $table->string('type');
            $table->string('category')->nullable();
            $table->text('amenities_description')->nullable();
            $table->text('rules')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('multi_booking_items');
        Schema::dropIfExists('multi_bookings');
    }
}
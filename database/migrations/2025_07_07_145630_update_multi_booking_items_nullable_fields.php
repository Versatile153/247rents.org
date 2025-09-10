<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateMultiBookingItemsNullableFields extends Migration
{
    public function up()
    {
        Schema::table('multi_booking_items', function (Blueprint $table) {
            $table->string('name', 255)->nullable()->change();
            $table->string('location', 255)->nullable()->change();
            $table->string('type', 255)->nullable()->change();
            $table->string('category', 255)->nullable()->change();
            $table->text('amenities_description')->nullable()->change();
            $table->text('rules')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('multi_booking_items', function (Blueprint $table) {
            $table->string('name', 255)->nullable(false)->change();
            $table->string('location', 255)->nullable(false)->change();
            $table->string('type', 255)->nullable(false)->change();
            $table->string('category', 255)->nullable(false)->change();
            $table->text('amenities_description')->nullable(false)->change();
            $table->text('rules')->nullable(false)->change();
        });
    }
}
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVenueFieldsToBookingsTable extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('name')->after('venue_id');
            $table->string('image')->nullable()->after('name');
            $table->string('location')->after('image');
            $table->decimal('price_per_day', 10, 2)->after('location');
            $table->string('type')->after('price_per_day');
            $table->integer('capacity')->after('type');
            $table->text('amenities_description')->nullable()->after('capacity');
            $table->text('rules')->nullable()->after('amenities_description');
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'name', 'image', 'location', 'price_per_day', 'type',
                'capacity', 'amenities_description', 'rules'
            ]);
        });
    }
} 
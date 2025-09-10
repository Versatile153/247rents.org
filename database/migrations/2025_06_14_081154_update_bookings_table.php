<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBookingsTable extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Rename venue_id to item_id
            $table->renameColumn('venue_id', 'item_id');
            // Add category column
            $table->string('category')->nullable()->after('type');
            // Ensure item_id is a foreign key to items
            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Drop foreign key
            $table->dropForeign(['item_id']);
            // Rename item_id back to venue_id
            $table->renameColumn('item_id', 'venue_id');
            // Drop category column
            $table->dropColumn('category');
        });
    }
}
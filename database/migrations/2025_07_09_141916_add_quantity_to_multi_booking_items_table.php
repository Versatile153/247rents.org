<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQuantityToMultiBookingItemsTable extends Migration
{
    public function up()
    {
        // If the table doesn't exist, create it
        if (!Schema::hasTable('multi_booking_items')) {
            Schema::create('multi_booking_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('multi_booking_id')->constrained('multi_bookings')->onDelete('cascade');
                $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
                $table->string('name')->nullable();
                $table->string('location')->nullable();
                $table->decimal('price_per_day', 8, 2);
                $table->string('type')->nullable();
                $table->string('category')->nullable();
                $table->text('amenities_description')->nullable();
                $table->text('rules')->nullable();
                $table->unsignedInteger('quantity')->default(1);
                $table->timestamps();
            });
        } else {
            // Add quantity column if table exists
            Schema::table('multi_booking_items', function (Blueprint $table) {
                if (!Schema::hasColumn('multi_booking_items', 'quantity')) {
                    $table->unsignedInteger('quantity')->default(1)->after('rules');
                }
            });
        }
    }

    public function down()
    {
        Schema::table('multi_booking_items', function (Blueprint $table) {
            if (Schema::hasColumn('multi_booking_items', 'quantity')) {
                $table->dropColumn('quantity');
            }
        });
        // Uncomment to drop the table entirely, if needed
        // Schema::dropIfExists('multi_booking_items');
    }
}
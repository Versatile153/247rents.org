
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVenuesTable extends Migration
{
    public function up()
    {
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->string('location');
            $table->decimal('price_per_day', 10, 2);
            $table->string('venue_type');
            $table->string('guest_capacity')->nullable();
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->integer('ratings_count')->default(0);
            $table->integer('discount')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('venues');
    }
}
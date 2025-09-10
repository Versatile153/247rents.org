<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description');
            $table->text('long_description');
            $table->string('image_path');
            $table->string('location');
            $table->decimal('price_per_day', 8, 2);
            $table->string('item_type');
            $table->string('guest_capacity');
            $table->integer('discount')->default(0);
            $table->json('amenities')->nullable();
            $table->text('amenities_description')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('availability_days');
            $table->time('availability_hours_start');
            $table->text('rules')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->boolean('approved')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
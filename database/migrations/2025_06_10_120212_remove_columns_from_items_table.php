<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        public function up(): void
        {
            Schema::table('items', function (Blueprint $table) {
                $table->dropColumn(['guest_capacity', 'amenities', 'availability_hours_start']);
            });
        }

        public function down(): void
        {
            Schema::table('items', function (Blueprint $table) {
                $table->string('guest_capacity')->nullable();
                $table->json('amenities')->nullable();
                $table->time('availability_hours_start')->nullable();
            });
        }
    };
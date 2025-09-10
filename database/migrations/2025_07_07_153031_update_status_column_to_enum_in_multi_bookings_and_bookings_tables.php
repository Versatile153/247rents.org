<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Optional: Convert 'confirmed' to 'approved' first if needed
        DB::table('multi_bookings')
            ->where('status', 'confirmed')
            ->update(['status' => 'approved']);

        // Alter status column to ENUM
        DB::statement("ALTER TABLE multi_bookings MODIFY COLUMN status ENUM('pending', 'approved', 'canceled') NOT NULL DEFAULT 'pending'");
    }

    public function down()
    {
        // Optional: revert 'approved' back to 'confirmed'
        DB::table('multi_bookings')
            ->where('status', 'approved')
            ->update(['status' => 'confirmed']);

        // Revert column to VARCHAR
        DB::statement("ALTER TABLE multi_bookings MODIFY COLUMN status VARCHAR(255) NOT NULL DEFAULT 'pending'");
    }
};

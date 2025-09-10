<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Item;

return new class extends Migration
{
    public function up(): void
    {
        // Modify the items table
        Schema::table('items', function (Blueprint $table) {
            // Add category column after item_type
            $table->string('category')->nullable()->after('item_type');

            // Change approved column from boolean to ENUM
            $table->enum('approved', ['yes', 'no'])->default('no')->change();
        });

        // Update existing data for approved column
        Item::where('approved', true)->update(['approved' => 'yes']);
        Item::where('approved', false)->update(['approved' => 'no']);
    }

    public function down(): void
    {
        // Modify the items table
        Schema::table('items', function (Blueprint $table) {
            // Drop category column
            $table->dropColumn('category');

            // Revert approved column to boolean
            $table->boolean('approved')->default(false)->change();
        });

        // Revert approved data
        Item::where('approved', 'yes')->update(['approved' => true]);
        Item::where('approved', 'no')->update(['approved' => false]);
    }
};
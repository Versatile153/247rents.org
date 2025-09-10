
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAmenitiesAvailabilityRulesToVenues extends Migration
{
    public function up()
    {
        Schema::table('venues', function (Blueprint $table) {
            $table->json('amenities')->nullable()->after('discount');
            $table->text('amenities_description')->nullable()->after('amenities');
            $table->json('availability')->nullable()->after('amenities_description');
            $table->text('rules')->nullable()->after('availability');
        });
    }

    public function down()
    {
        Schema::table('venues', function (Blueprint $table) {
            $table->dropColumn(['amenities', 'amenities_description', 'availability', 'rules']);
        });
    }
}

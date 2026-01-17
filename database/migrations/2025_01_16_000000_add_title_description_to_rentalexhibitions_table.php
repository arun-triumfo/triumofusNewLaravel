<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTitleDescriptionToRentalexhibitionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rentalexhibitions', function (Blueprint $table) {
            if (!Schema::hasColumn('rentalexhibitions', 'title')) {
                $table->string('title')->nullable()->after('metadesc');
            }
            if (!Schema::hasColumn('rentalexhibitions', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rentalexhibitions', function (Blueprint $table) {
            if (Schema::hasColumn('rentalexhibitions', 'title')) {
                $table->dropColumn('title');
            }
            if (Schema::hasColumn('rentalexhibitions', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
}


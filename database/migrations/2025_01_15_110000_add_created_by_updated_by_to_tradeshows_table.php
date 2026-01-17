<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCreatedByUpdatedByToTradeshowsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tradeshows', function (Blueprint $table) {
            if (!Schema::hasColumn('tradeshows', 'created_by')) {
                $table->string('created_by', 100)->nullable()->after('status');
            }
            if (!Schema::hasColumn('tradeshows', 'updated_by')) {
                $table->string('updated_by', 100)->nullable()->after('created_by');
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
        Schema::table('tradeshows', function (Blueprint $table) {
            if (Schema::hasColumn('tradeshows', 'created_by')) {
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('tradeshows', 'updated_by')) {
                $table->dropColumn('updated_by');
            }
        });
    }
}


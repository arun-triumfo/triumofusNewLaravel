<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('form_type', 50); // '3d_design', 'booth_quote', 'schedule_call', 'contact', 'blog_quote'
            $table->string('name', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('eventname', 255)->nullable();
            $table->string('eventcity', 100)->nullable();
            $table->string('boothsize', 100)->nullable();
            $table->string('budget', 100)->nullable();
            $table->string('cmpnyname', 255)->nullable();
            $table->string('call_time', 100)->nullable();
            $table->text('information')->nullable();
            $table->string('pageurl', 500)->nullable();
            $table->string('ipadd', 50)->nullable();
            $table->string('full_number', 50)->nullable();
            $table->timestamps();
            $table->index('form_type');
            $table->index('email');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leads');
    }
}


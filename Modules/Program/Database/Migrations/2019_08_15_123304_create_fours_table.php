<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFoursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fours', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_region');
            $table->integer('id_dex');
            $table->integer('id_user');
            $table->integer('id_program');
            $table->string('service_no')->comment('Les contrats BT');
            $table->string('mt')->default(null)->nullable(true)->comment('Les contrats MT en cas d\'existance');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fours');
    }
}

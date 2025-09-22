<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRelaunchSuppliesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('relaunch_supplies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_supply')->unsigned();
            $table->integer('id_relaunch')->unsigned();
            $table->integer('id_buyer')->unsigned();
            $table->integer('id_user')->unsigned();
            $table->text('comment')->nullable(true)->default(null);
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
        Schema::dropIfExists('relaunch_supplies');
    }
}

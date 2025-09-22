<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateElectricianSessionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('electrician_sessions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_session')->unsigned();
            $table->integer('id_electrician')->unsigned();
            $table->double('mark');
            $table->boolean('visibility')->default(true);;
            $table->integer('created_by')->unsigned();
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
        Schema::dropIfExists('electrician_sessions');
    }
}

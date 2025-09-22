<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJustificatifsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('program_justificatifs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_program')->unsigned();
            $table->integer('id_budget')->unsigned();
            $table->integer('id_user')->unsigned();
            $table->double('nis_rad');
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
        Schema::dropIfExists('program_justificatifs');
    }
}

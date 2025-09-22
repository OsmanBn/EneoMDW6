<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSecteursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //Un domaine de création de la tâche
        Schema::create('processus_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('id_icon')->unsigned();
            $table->integer('id_domaine')->unsigned()->default(0);
            $table->string('color')->default('#2C75FF');
            $table->text('comment')->default(null)->nullable(true);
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
        Schema::dropIfExists('processus_tasks');
    }
}

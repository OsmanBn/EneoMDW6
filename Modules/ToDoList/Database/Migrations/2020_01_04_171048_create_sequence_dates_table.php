<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSequenceDatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //La table de calendrier de date, date début d'une frequence et la date de fin
        Schema::create('frequence_date_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_frequence')->unsigned();
            $table->integer('id_task')->unsigned();
            $table->dateTime('date_in')->comment('La date début d\'exécution de la tâche');
            $table->dateTime('date_out')->comment('La date fin d\'exécution de la tâche');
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
        Schema::dropIfExists('frequence_date_tasks');
    }
}

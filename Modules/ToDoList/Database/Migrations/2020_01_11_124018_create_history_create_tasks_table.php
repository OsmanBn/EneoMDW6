<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHistoryCreateTasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('history_create_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_task')->unsigned();
            $table->integer('id_frequence')->unsigned();
            $table->integer('id_date')->unsigned();
            $table->dateTime('date_in')->comment('La date début d\'exécution de la tâche');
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
        Schema::dropIfExists('history_create_tasks');
    }
}

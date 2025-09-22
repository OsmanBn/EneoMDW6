<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //Une tâche
        Schema::create('tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_processus')->unsigned()->comment('Le domaine de la tâche');
            $table->integer('id_frequence')->unsigned()->comment('La frequence d\'exécution de la tâche');
//            $table->integer('id_responsable')->unsigned()->comment('Celui qui doit exécuter la tâche');
            $table->integer('id_supervision')->unsigned()->default(0)
                ->comment('Celui qui supervise la tâche, le n+1');
            $table->integer('id_alert')->unsigned()->comment('La frequence d\'alerte de la tâche');
            $table->integer('id_escalade')->unsigned()->default(0)
                ->comment('Le big boss à qui on previent quand la tâche n\'est pas faite');
            $table->integer('id_user')->unsigned()->default(1)
                ->comment('Utilisateur qui a créé la tâche');
            $table->integer('id_group')->unsigned()->comment('Le group à qui est associé la tâche');
            $table->integer('count')->default(1)->comment('le nombre de fois que la tâche se créé');
            $table->integer('delai')->default(1)->comment('Le délai d\'exécution de la tâche');
            $table->boolean('visibility')->default(true)->comment('Si la tâche est active ou pas');
            $table->string('name')->comment('Le nom de l\'objet tâche');
            $table->dateTime('current_deadline')->default(null)->nullable(true)
                ->comment('La date fin d\'exécution de la tâche en cours');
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
        Schema::dropIfExists('tasks');
    }
}

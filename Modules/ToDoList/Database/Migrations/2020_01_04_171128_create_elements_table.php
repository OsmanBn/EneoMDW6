<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateElementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //Un objet tâche
        Schema::create('detail_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_task')->unsigned()->comment('L\'identifiant de la tâche');
            $table->integer('id_user')->unsigned()->comment('L\'identifiant de l\'exécutant de la tâche');
            $table->integer('id_date')->unsigned()->comment('La plage de temps de la tâche');
//            $table->string('color')->default('white');
            $table->boolean('escalade')->default(false)->comment('Si on déjà envoyé à son patron');
            $table->boolean('cannot')->default(false);
            $table->boolean('resolve')->default(false);
            $table->boolean('alert')->default(false);
            $table->dateTime('date_alert')->default(null)->nullable(true)
                ->comment('La date à laquelle je dois alerter l\'utilisateur');
            $table->dateTime('deadline')->comment('Une date au plus tard');
            $table->dateTime('date')->comment('Une date au plus tard');
            $table->string('type')->default('automatic')->comment('Permet de différencier d\'où vient la tâche');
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
        Schema::dropIfExists('detail_tasks');
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlertsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alert_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('number')->comment('Nombre de jour pour alerter l\'utilisateur');
            $table->time('hour')->default(\Carbon\Carbon::createFromTime(8,0,0))
                ->comment('L\'heure de l\'alerte de la tâche, 8h par défaut');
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
        Schema::dropIfExists('alert_tasks');
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSequencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //La table de frequence d'alerte
        Schema::create('frequence_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->comment('Le label de la frequence');
            $table->decimal('number_day')->comment('Nombre de jours de la frequence');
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
        Schema::dropIfExists('frequence_tasks');
    }
}

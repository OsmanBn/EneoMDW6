<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBesoinsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('besoins', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_grade')->unsigned();
            $table->integer('id_user')->unsigned();
            $table->integer('id_update')->unsigned()->default(0);
            $table->integer('id_ast')->unsigned()->default(0);
            $table->integer('id_critique')->unsigned()->default(0);
            $table->integer('id_categorie')->unsigned();
            $table->integer('id_feuille')->unsigned();
            $table->integer('id_ressource')->unsigned()->default(0);
            $table->integer('id_demande')->unsigned()->default(0);
            $table->date('date')->default(null)->nullable(true);
            $table->string('lieu');
            $table->string('fonction');
            $table->boolean('besoin')->default(false);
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
        Schema::dropIfExists('besoins');
    }
}

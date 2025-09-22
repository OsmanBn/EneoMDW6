<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFeedersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('feeders', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_region')->unsigned();//Région
            $table->integer('id_leader')->unsigned();//FL
            $table->integer('id_feature')->unsigned();//Caractéristique du leader
            $table->integer('id_title')->unsigned();//Titre officiel du leader social
            $table->integer('id_user')->unsigned();//User saisie
            $table->string('chief');//Nom du chef du village
            $table->date('date');//Date de formation du leader
            $table->string('village');//Nom du bloc ou village
            $table->integer('id_statut')->unsigned();//Statut sensibilisation
            $table->string('phone');//Phone number of chief
            $table->integer('number');//Number of sensibilize
            $table->string('depart');//Depart ou Feeder HTA
            $table->string('trunk');//Dérivation ou Tronçon du départ ou Feeder HTA
            $table->text('comment')->default(null)->nullable(true);//Commentaire ou Observation
            $table->boolean('visibility')->default(true);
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
        Schema::dropIfExists('feeders');
    }
}

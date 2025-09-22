<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFreaksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hfreaks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_freak')->unsigned();
            $table->integer('id_region')->unsigned();
            $table->integer('id_dex')->unsigned();
            $table->integer('id_equipe')->unsigned();
            $table->date('date');
            $table->string('gps_cms')->nullable(true);
            $table->string('service_no')->nullable(true);
            $table->string('bill_no')->nullable(true)->default(null);
            $table->string('compteur')->nullable(true);
            $table->string('compteur_cms')->nullable(true)->default(null);
            $table->integer('id_type_cms')->unsigned();
            $table->integer('id_fil')->unsigned();
            $table->string('puissance_cms');
            $table->string('puissance')->nullable(true);
            $table->string('intensite')->nullable(true);
            $table->integer('id_statut_freak')->unsigned()->default(1);
            $table->string('bilan')->nullable(true)->default(null);
            $table->string('index')->nullable(true);
            $table->string('name_cms')->nullable(true);
            $table->string('name')->nullable(true);
            $table->string('phone')->nullable(true);
            $table->string('type')->nullable(true);
            $table->string('agence')->nullable(true)->default(null);
            $table->string('x')->nullable(true)->default(null);
            $table->string('y')->nullable(true)->default(null);
            $table->boolean('fraude');
            $table->boolean('anomalie');
            $table->string('gps')->nullable(true);
            $table->string('premise_cms')->nullable(true);
            $table->integer('id_type')->unsigned();
            $table->integer('id_anomalie')->unsigned();
            $table->integer('id_action')->unsigned()->default(0);
            $table->integer('id_activity')->unsigned()->default(0);
            $table->integer('id_entreprise')->unsigned()->default(0);
            $table->integer('id_user')->unsigned();
            $table->double('facture')->default(0);
            $table->double('reglement')->default(0);
            $table->double('conso_cms')->nullable(true)->default(null);
            $table->string('normal')->nullable(true)->default(null);
            $table->text('comment')->default(null)->nullable(true);
            $table->boolean('foyer')->default(false);
            $table->boolean('visibility')->default(true);
            $table->boolean('paiment')->default(false);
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
        Schema::dropIfExists('hfreaks');
    }
}

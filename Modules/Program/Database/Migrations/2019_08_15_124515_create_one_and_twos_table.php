<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOneAndTwosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('one_and_twos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_region')->unsigned()->comment('région du projet');
            $table->integer('id_dex')->unsigned()->comment('dex du projet');
            $table->integer('id_action')->unsigned()->default(0)->comment('Action appliqué au projet');
            $table->integer('id_user')->unsigned()->comment('utilisateur qui crée le projet');
            $table->integer('id_resolve')->unsigned()->default(0)->comment('utilisateur qui fait la dernière modification du projet');
            $table->integer('cod_program')->comment('le programme associé au projet');
            $table->integer('id_statut')->unsigned()->default(1)->comment('le statut actuel du projet');
            $table->string('name')->comment('Le nom du projet');
            $table->date('date')->comment('Date de création du projet');
            $table->integer('transfo');
            $table->double('km_mt');
            $table->double('km_bt');
            $table->date('date_livraison');
            $table->boolean('resolve')->default(false);
            $table->text('comment')->nullable(true)->default(null);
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
        Schema::dropIfExists('one_and_twos');
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTypeNormalisationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('type_normalisations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_freak')->unsigned();
            $table->string('type');
            $table->double('facture');
            $table->double('reglement');
            $table->string('normalize')->default(null)->nullable(true);
            $table->integer('statut')->unsigned();
            $table->date('date');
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
        Schema::dropIfExists('type_normalisations');
    }
}

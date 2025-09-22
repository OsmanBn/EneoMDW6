<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFraudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fraudes', function (Blueprint $table) {
            $table->increments('id');
            $table->double('nis_rad');
            $table->double('cod_cli');
            $table->double('cod_unicom'); 
            $table->double('num_rec');
            $table->double('consommation')->nullable(true);
            $table->double('id_referencia');
            $table->double('facture');
            $table->double('reglement');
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
        Schema::dropIfExists('fraudes');
    }
}

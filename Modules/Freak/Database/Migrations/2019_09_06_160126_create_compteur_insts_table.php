<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompteurInstsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compteur_insts', function (Blueprint $table) {
            $table->increments('id');
            $table->double('id_apa');
            $table->double('nis_rad')->nullable(true);
            $table->string('num_apa');
            $table->double('num_sum')->nullable(true);
            $table->date('f_inst');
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
        Schema::dropIfExists('compteur_insts');
    }
}

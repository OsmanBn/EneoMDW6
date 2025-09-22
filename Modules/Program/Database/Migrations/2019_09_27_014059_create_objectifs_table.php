<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObjectifsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('objectifs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_region')->unsigned();
            $table->integer('id_dex')->unsigned();
            $table->date('date')->default(now());
            $table->integer('p1_projet');
            $table->integer('p1_illegaux');
            $table->integer('p2_transfo');
            $table->integer('p2_illegaux');
            $table->integer('p4_normal');
            $table->integer('p4_cpt_com');
            $table->integer('p4_pas_bt_mt');
            $table->integer('p5_normal');
            $table->integer('p5_ep');
            $table->integer('id_create')->unsigned()->default(0);
            $table->integer('id_update')->unsigned()->default(0);
            $table->string('comment')->default(null)->nullable(true);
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
        Schema::dropIfExists('objectifs');
    }
}

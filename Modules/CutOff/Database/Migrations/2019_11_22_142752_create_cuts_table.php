<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCutsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cuts', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_region')->unsigned()->nullable(true)->default(0);
            $table->integer('id_dex')->unsigned()->nullable(true)->default(0);
            $table->integer('id_agence')->unsigned()->nullable(true)->default(0);
            $table->integer('id_cut')->unsigned();
            $table->integer('id_assigner')->unsigned()->default(0);
            $table->integer('id_team')->unsigned()->default(0);
            $table->string('category');
            $table->string('type');
            $table->string('resolve');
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
        Schema::dropIfExists('cuts');
    }
}

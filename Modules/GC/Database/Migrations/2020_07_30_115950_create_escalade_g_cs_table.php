<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEscaladeGCsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('escalade_g_cs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_gc')->unsigned();
            $table->integer('id_user')->unsigned();
            $table->integer('id_copie')->unsigned();
            $table->string('type');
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
        Schema::dropIfExists('escalade_g_cs');
    }
}

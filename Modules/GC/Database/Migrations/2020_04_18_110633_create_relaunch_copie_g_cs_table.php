<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRelaunchCopieGCsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('relaunch_copie_g_cs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_relaunch')->unsigned();
            $table->integer('id_copie')->unsigned();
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
        Schema::dropIfExists('relaunch_copie_g_cs');
    }
}

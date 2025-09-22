<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGCsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('g_cs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_region')->unsigned();
            $table->integer('id_dex')->unsigned();
            $table->integer('id_agence')->unsigned();
            $table->integer('id_complaint')->unsigned();
            $table->integer('id_client')->unsigned();
            $table->integer('id_kam')->unsigned();
            $table->integer('id_assign')->unsigned()->default(0);
            $table->string('type')->default('import');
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
        Schema::dropIfExists('g_cs');
    }
}

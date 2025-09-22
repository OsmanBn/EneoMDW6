<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateElectriciansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('electricians', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_region')->unsigned();
            $table->integer('id_dex')->unsigned();
            $table->integer('id_contractor')->unsigned();
            $table->integer('id_function')->unsigned();
            $table->integer('id_exploitation')->unsigned();
            $table->integer('id_sanction')->unsigned()->default(0);
            $table->integer('id_habilitation')->unsigned()->default(0);
            $table->integer('id_health')->unsigned()->default(0);
            $table->date('born_at');
            $table->string('matricule');
            $table->string('name');
            $table->string('email')->nullable(true)->default(null);
            $table->string('town')->default(null)->nullable(true);
            $table->text('comment')->default(null)->nullable(true);
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned();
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
        Schema::dropIfExists('electricians');
    }
}

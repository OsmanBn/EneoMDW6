<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHTrainingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('h_trainings', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_training')->unsigned();
            $table->integer('id_type')->unsigned();
            $table->integer('id_purpose')->unsigned();
            $table->string('code');
            $table->string('name');
            $table->integer('validity')->unsigned();
            $table->boolean('activate')->default(true);
            $table->boolean('visibility')->default(true);
            $table->text('comment')->nullable(true)->default(null);
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned();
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
        Schema::dropIfExists('h_trainings');
    }
}

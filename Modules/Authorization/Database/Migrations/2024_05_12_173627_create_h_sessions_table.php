<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHSessionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('h_sessions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_session')->unsigned();
            $table->integer('id_region')->unsigned();
            $table->integer('id_training')->unsigned();
            $table->integer('id_purpose')->unsigned();
            $table->integer('id_parent')->unsigned()->default(0);
            $table->integer('id_habilitation')->unsigned();
            $table->integer('id_center')->unsigned();
            $table->string('code')->nullable(false);
            $table->string('name');
            $table->string('trainer');
            $table->string('place');
            $table->date('date');
            $table->time('hour');
            $table->integer('duration')->unsigned();
            $table->integer('mark')->unsigned();
            $table->date('start_at');
            $table->date('end_at');
            $table->boolean('active')->default(true);
            $table->text('comment')->default(null)->nullable(true);
            $table->boolean('visibility')->default(true);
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
        Schema::dropIfExists('h_sessions');
    }
}

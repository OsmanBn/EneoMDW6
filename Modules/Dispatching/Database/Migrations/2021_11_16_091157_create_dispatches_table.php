<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDispatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dispatches', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_region')->unsigned();
            $table->integer('id_dex')->unsigned();
            $table->integer('id_agence')->unsigned();
            $table->integer('id_dispatch')->unsigned();
            $table->string('type');
            $table->string('name')->nullable(true)->default(null);
            $table->date('date')->default(now()->addHour(1));
            $table->time('time')->default(now()->addHour(1));
            $table->text('comment')->nullable(true)->default(null);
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
        Schema::dropIfExists('dispatches');
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateElectricianHabilitationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('electrician_habilitations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_habilitation')->unsigned();
            $table->integer('id_electrician')->unsigned();
            $table->string('ref')->default(null)->nullable(true);
            $table->date('start_at')->nullable(false);
            $table->date('end_at')->nullable(false);
            $table->date('sign_at')->default(null)->nullable(true);
            $table->string('sign_by')->default(null)->nullable(true);
            $table->string('place')->nullable(false);
            $table->text('comment')->default(null)->nullable(true);
            $table->integer('created_by')->unsigned();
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
        Schema::dropIfExists('electrician_habilitations');
    }
}

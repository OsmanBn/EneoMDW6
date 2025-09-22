<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateElectricianSanctionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('electrician_sanctions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_result')->unsigned();
            $table->integer('id_electrician')->unsigned();
            $table->date('start_at')->nullable(false);
            $table->date('end_at')->default(null)->nullable(true);
            $table->date('sign_at')->default(null)->nullable(true);
            $table->string('sign_by')->default(null)->nullable(true);
            $table->string('correction')->default(null)->nullable(true);
            $table->string('decision')->default(null)->nullable(true);
            $table->string('motif')->default(null)->nullable(true);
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
        Schema::dropIfExists('electrician_sanctions');
    }
}

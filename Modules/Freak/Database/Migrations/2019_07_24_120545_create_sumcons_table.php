<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSumconsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sumcons', function (Blueprint $table) {
            $table->increments('id');
            $table->double('nis_rad');
            $table->double('cod_cli');
            $table->double('NIF');
            $table->double('num_sum');
            $table->double('cod_unicom');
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
        Schema::dropIfExists('sumcons');
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOSCutsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('o_s_cuts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('region')->nullable(true);
            $table->string('dex')->nullable(true);
            $table->string('agence')->nullable(true);
            $table->double('num_os');
            $table->string('type_os');
            $table->string('est_os');
            $table->string('category');
            $table->date('date');
            $table->date('close');
            $table->double('nis_rad')->nullable(true);
            $table->string('name')->nullable(true);
            $table->string('gps')->nullable(true);
            $table->string('compteur')->nullable(true);
            $table->text('comment')->default(null)->nullable(true);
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
        Schema::dropIfExists('o_s_cuts');
    }
}

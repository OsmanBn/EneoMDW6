<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateComplaintsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->increments('id');
            $table->string('region');
            $table->string('division');
            $table->string('agence');
            $table->double('numero_rec');
            $table->double('service_no');
            $table->string('statut');
            $table->string('etat');
            $table->string('complaint_type');
            $table->date('date');
            $table->date('date_update');
            $table->string('create');
            $table->string('client');
            $table->string('costumer');
            $table->string('costumer_type');
            $table->string('gestion');
            $table->string('phone');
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
        Schema::dropIfExists('complaints');
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRequestGCsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_g_cs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('region')->nullable(true);
            $table->string('division')->nullable(true);
            $table->string('agence')->nullable(true);
            $table->double('numero_rec')->default(null)->nullable(true);
            $table->double('service_no')->nullable(true);
            $table->string('statut')->default('PENDING WITH ACTIVITY');
            $table->string('etat')->default('INSTANCE');
            $table->string('complaint_type');
            $table->integer('id_type')->unsigned();
            $table->date('date');
            $table->date('date_update')->default(null)->nullable(true);
            $table->string('create');
            $table->string('client')->nullable(true);
            $table->string('costumer_type');
            $table->string('phone')->nullable(true)->default(null);
            $table->boolean('visibility')->default(true);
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
        Schema::dropIfExists('request_g_cs');
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSuppliesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_region')->unsigned()->default(0);
            $table->integer('id_dex')->unsigned()->default(0);
            $table->integer('id_direction')->unsigned();
            $table->string('name');
            $table->string('invest');
            $table->string('code');
            $table->string('chief');
            $table->integer('id_statut')->unsigned()->default(1);
            $table->integer('id_buyer')->unsigned()->default(0);
            $table->date('begin_date')->default(null)->nullable(true)->comment('La date à laquelle on a transmis le cahier de charge dans le système');
            $table->date('analyze_date')->default(null)->nullable(true);
            $table->date('buyer_date')->default(null)->nullable(true);
            $table->date('cadrage_date')->default(null)->nullable(true);
            $table->date('mount_date')->default(null)->nullable(true);
            $table->date('sign_date')->default(null)->nullable(true);
            $table->date('valid_date')->default(null)->nullable(true);
            $table->date('approve_date')->default(null)->nullable(true);
            $table->date('launch_date')->default(null)->nullable(true);
            $table->date('receive_date')->default(null)->nullable(true);
            $table->date('assign_date')->default(null)->nullable(true);
            $table->date('end_date')->default(null)->nullable(true)->comment('La date à laquelle on finir l\'appel d\'offre');
            $table->date('analyze_prev_date')->default(null)->nullable(true);
            $table->date('buyer_prev_date')->default(null)->nullable(true);
            $table->date('cadrage_prev_date')->default(null)->nullable(true);
            $table->date('mount_prev_date')->default(null)->nullable(true);
            $table->date('sign_prev_date')->default(null)->nullable(true);
            $table->date('valid_prev_date')->default(null)->nullable(true);
            $table->date('approve_prev_date')->default(null)->nullable(true);
            $table->date('launch_prev_date')->default(null)->nullable(true);
            $table->date('receive_prev_date')->default(null)->nullable(true);
            $table->date('assign_prev_date')->default(null)->nullable(true);
            $table->date('end_prev_date')->default(null)->nullable(true)->comment('La date à laquelle on prévoir faire finir l\'appel d\'offre');
            $table->integer('created_by')->unsigned();
            $table->boolean('visibility')->default(true);
            $table->boolean('reply')->default(false);
            $table->boolean('resolve')->default(false);
            $table->text('description');
            $table->string('prev')->default(null)->nullable(true);
            $table->string('actual')->default(null)->nullable(true);
            $table->string('next')->default(null)->nullable(true);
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
        Schema::dropIfExists('supplies');
    }
}

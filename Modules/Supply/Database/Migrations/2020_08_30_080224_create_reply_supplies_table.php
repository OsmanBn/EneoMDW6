<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReplySuppliesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reply_supplies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_supply')->unsigned();
            $table->integer('id_user')->unsigned();
            $table->boolean('reply')->default(false);
            $table->text('comment')->nullable(true)->default(null)->comment('La raison du refus');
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
        Schema::dropIfExists('reply_supplies');
    }
}

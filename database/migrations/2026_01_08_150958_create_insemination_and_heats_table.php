<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInseminationAndHeatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('insemination_and_heats', function (Blueprint $table) {
            $table->id();
            $table->integer('cattel_id')->nullable();
            $table->date('insemination_date')->nullable();
            $table->time('insemination_time')->nullable();
            $table->date('heat_date')->nullable();
            $table->time('heat_time')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('insemination_and_heats');
    }
}

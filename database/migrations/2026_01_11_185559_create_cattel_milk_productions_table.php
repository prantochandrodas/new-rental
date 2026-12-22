<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCattelMilkProductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cattel_milk_productions', function (Blueprint $table) {
            $table->id();
            $table->integer('cattel_id')->nullable();
            $table->date('date')->nullable();
            $table->decimal('morning_production')->nullable();
            $table->decimal('afternoon_production')->nullable();
            $table->decimal('night_production')->nullable();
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
        Schema::dropIfExists('cattel_milk_productions');
    }
}

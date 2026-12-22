<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTotalMilkCollectedsTable extends Migration
{
    public function up()
    {
        Schema::create('total_milk_collecteds', function (Blueprint $table) {
            $table->id();
            $table->decimal('total_liter', 10, 2)->default(0); // Stores total liters of milk
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('total_milk_collecteds');
    }
}

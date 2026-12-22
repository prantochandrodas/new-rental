<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDailyAverageMilkSalePricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('daily_average_milk_sale_prices', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->decimal('qty')->nullable();
            $table->decimal('average_price')->nullable();
            $table->decimal('final_price')->nullable();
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
        Schema::dropIfExists('daily_average_milk_sale_prices');
    }
}

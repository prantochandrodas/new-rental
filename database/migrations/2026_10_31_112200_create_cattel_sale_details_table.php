<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCattelSaleDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cattel_sale_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cattel_sale_id')->index();
            $table->unsignedBigInteger('cattel_id')->index();
            $table->decimal('price', 20, 2)->default(0);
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
        Schema::dropIfExists('cattel_sale_details');
    }
}
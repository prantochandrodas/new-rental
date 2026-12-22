<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_masters', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->nullable();
            $table->bigInteger('customer_id')->nullable();
            $table->decimal('total_price')->nullable();
            $table->decimal('total_due')->nullable();
            $table->date('date')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->time('sale_time')->nullable();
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
        Schema::dropIfExists('sales_masters');
    }
}

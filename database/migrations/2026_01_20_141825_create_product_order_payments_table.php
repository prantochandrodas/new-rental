<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductOrderPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_order_payments', function (Blueprint $table) {
            $table->id();
            $table->integer('invoice_no');
            $table->integer('order_id');
            $table->decimal('amount', 20, 2);
            $table->string('fund_id')->nullable();
            $table->string('bank_id')->nullable();
            $table->string('account_id')->nullable();
            $table->date('date')->nullable();
            $table->tinyInteger('status')->nullable();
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
        Schema::dropIfExists('product_order_payments');
    }
}

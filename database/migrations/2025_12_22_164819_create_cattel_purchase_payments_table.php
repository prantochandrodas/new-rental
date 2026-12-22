<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCattelPurchasePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cattel_purchase_payments', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->integer('cattel_id')->nullable();
            $table->integer('fund_id')->nullable();
            $table->integer('bank_id')->nullable();
            $table->integer('account_id')->nullable();
            $table->string('cheque_no')->nullable();
            $table->string('payment_type')->nullable();
            $table->decimal('amount', 20, 2)->nullable();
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
        Schema::dropIfExists('cattel_purchase_payments');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCattelSalePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cattel_sale_payments', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no')->nullable();
            $table->integer('fund_id')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_no')->nullable();
            $table->string('cheque_no')->nullable();
            $table->date('cheque_issue_date')->nullable();
            $table->date('date')->nullable();
            $table->decimal('amount', 20, 2)->default(0);
            $table->tinyInteger('status')->comment('0=pendding,1=approve,2=reject')->default(1);
            $table->tinyInteger('is_advance')->default(0);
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
        Schema::dropIfExists('cattel_sale_payments');
    }
}
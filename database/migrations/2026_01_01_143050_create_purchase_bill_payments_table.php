<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseBillPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_bill_payments', function (Blueprint $table) {
            $table->id();
            $table->integer('bill_id')->nullable();
            $table->string('qunick_no')->nullable();
            $table->integer('fund_id')->nullable();
            $table->integer('bank_id')->nullable();
            $table->integer('account_id')->nullable();
            $table->string('check_no')->nullable();
            $table->decimal('amount', 20, 2)->nullable();
            $table->date('date')->nullable();
            $table->tinyInteger('status')->comment('0 = Pending, 1 = Approved, 2 = Rejected')->nullable();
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
        Schema::dropIfExists('purchase_bill_payments');
    }
}

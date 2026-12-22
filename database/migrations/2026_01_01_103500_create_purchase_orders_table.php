<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id')->nullable();
            $table->integer('supplier_id')->nullable();
            $table->integer('requisition_id')->nullable();
            $table->string('qunick_no')->nullable();
            $table->decimal('total_quantity', 20, 2)->nullable();
            $table->decimal('total_amount', 20, 2)->nullable();
            $table->date('date')->nullable();
            $table->tinyInteger('status')->comment('0 = Pending, 1 = Approved, 2 = Rejected')->nullable();
            $table->tinyInteger('recived_status')->comment('0 = Not Recived, 1 = Fully Recived, 2 = Partialy Recived')->nullable();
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
        Schema::dropIfExists('purchase_orders');
    }
}
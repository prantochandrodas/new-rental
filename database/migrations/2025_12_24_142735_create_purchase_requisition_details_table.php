<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseRequisitionDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_requisition_details', function (Blueprint $table) {
            $table->id();
            $table->integer('requisition_id')->nullable();
            $table->integer('item_id')->nullable();
            $table->decimal('quantity', 20, 2)->nullable();
            $table->decimal('receive_quantity', 20, 2)->nullable();
            $table->decimal('price', 20, 2)->nullable();
            $table->decimal('total_price', 20, 2)->nullable();
            $table->string('attachment', 20, 2)->nullable();
            $table->text('note')->nullable();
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
        Schema::dropIfExists('purchase_requisition_details');
    }
}

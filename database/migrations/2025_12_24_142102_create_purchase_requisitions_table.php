<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseRequisitionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_requisitions', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id')->nullable();
            $table->integer('supplier_id')->nullable();
            $table->string('ref_no')->nullable();
            $table->decimal('total_quantity', 20, 2)->nullable();
            $table->decimal('total_amount', 20, 2)->nullable();
            $table->date('requisition_date')->nullable();
            $table->integer('approval_date')->nullable();
            $table->integer('approved_by')->nullable();
            $table->integer('rejected_by')->nullable();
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
        Schema::dropIfExists('purchase_requisitions');
    }
}

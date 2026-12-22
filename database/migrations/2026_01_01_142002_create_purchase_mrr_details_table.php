<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseMrrDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_mrr_details', function (Blueprint $table) {
            $table->id();
            $table->integer('mrr_no')->nullable();
            $table->integer('item_id')->nullable();
            $table->decimal('quantity', 20, 2)->nullable();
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
        Schema::dropIfExists('purchase_mrr_details');
    }
}
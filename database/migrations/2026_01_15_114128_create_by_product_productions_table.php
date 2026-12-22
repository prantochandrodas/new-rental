<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateByProductProductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('by_product_productions', function (Blueprint $table) {
            $table->id();
            $table->integer('used_item_id')->nullable();
            $table->integer('produced_item_id')->nullable();
            $table->decimal('used_quantity', 20, 2)->nullable();
            $table->decimal('production_quantity', 20, 2)->nullable();
            $table->decimal('production_cost', 20, 2)->nullable();
            $table->date('date')->nullable();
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
        Schema::dropIfExists('by_product_productions');
    }
}

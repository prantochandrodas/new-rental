<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdditionalRenterAdvanceDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('additional_renter_advance_details', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('renter_id')->nullable();
            $table->decimal('advance_amount')->nullable();
            $table->decimal('paid_advance_amount')->nullable();
            $table->decimal('advance_due_amount')->nullable();
            $table->date('date')->nullable();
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
        Schema::dropIfExists('additional_renter_advance_details');
    }
}

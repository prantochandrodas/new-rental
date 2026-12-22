<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRenterLeaveDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('renter_leave_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('property_id')->nullable();
            $table->unsignedInteger('floor_id')->nullable();
            $table->unsignedInteger('unit_id')->nullable();
            $table->unsignedInteger('renter_id')->nullable();
            $table->date('rent_start_date')->nullable();
            $table->date('rent_end_date')->nullable();
            $table->decimal('advance_left')->nullable();
            $table->decimal('current_due')->nullable();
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
        Schema::dropIfExists('renter_leave_details');
    }
}

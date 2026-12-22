<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVaccineRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vaccine_records', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->date('next_apply_date')->nullable();
            $table->date('reminder_apply_date')->nullable();
            $table->integer('cattel_id')->nullable();
            $table->integer('item_id')->nullable();
            $table->decimal('quantity', 20, 2)->nullable();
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
        Schema::dropIfExists('vaccine_records');
    }
}
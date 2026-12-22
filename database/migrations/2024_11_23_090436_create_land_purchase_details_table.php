<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLandPurchaseDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('land_purchase_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->onDelete('cascade');
            $table->string('dolil_no')->nullable();
            $table->string('rs_dag_no')->nullable();
            $table->string('khatian_no')->nullable();
            $table->string('khazna_no')->nullable();
            $table->string('shotangso')->nullable();
            $table->string('per_shotangso_rate')->nullable();
            $table->double('total_amount')->nullable();
            $table->double('medium_amount')->nullable();
            $table->integer('type')->nullable();
            $table->string('remarks')->nullable();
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
        Schema::dropIfExists('land_purchase_details');
    }
}

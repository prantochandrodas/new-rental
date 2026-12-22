<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCattelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cattels', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->integer('supplier_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('breed_id')->nullable();
            $table->string('code')->nullable();
            $table->string('weight')->nullable();
            $table->text('details')->nullable();
            $table->text('mother_details')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->text('note')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->date('purchase_date')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('company_id')->nullable();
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
        Schema::dropIfExists('cattels');
    }
}

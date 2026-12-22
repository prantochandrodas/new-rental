<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLandDocumetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('land_documets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_details_id')->constrained()->onDelete('cascade');
            $table->string('land_documents')->nullable();
            $table->string('land_documents_type_name')->nullable();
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
        Schema::dropIfExists('land_documets');
    }
}

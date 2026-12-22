<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCattlemenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cattlemen', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('salary', 12, 2)->default(0);
            $table->date('work_start_date');
            $table->text('description')->nullable();
            $table->string('document')->nullable(); // pdf / image file name
            $table->tinyInteger('status')->default(1);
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
        Schema::dropIfExists('cattlemen');
    }
}

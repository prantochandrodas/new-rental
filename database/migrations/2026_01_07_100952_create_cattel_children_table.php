<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCattelChildrenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cattel_children', function (Blueprint $table) {
            $table->id();
            $table->integer('cattel_id'); // মূল গবাদি পশু
            $table->string('code')->unique(); // বাচ্চার কোড
            $table->date('birth_date')->nullable(); // জন্ম তারিখ
            $table->decimal('weight', 20, 2)->nullable(); // ওজন
            $table->string('color')->nullable(); // রং
            $table->text('note')->nullable(); // নোট/বিবরণ
            $table->text('details')->nullable(); // নোট/বিবরণ
            $table->text('mother_details')->nullable(); // নোট/বিবরণ
            $table->tinyInteger('status')->default(1); // 1=Active, 0=Inactive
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
        Schema::dropIfExists('cattel_children');
    }
}

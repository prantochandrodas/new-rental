<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMilkEntriesTable extends Migration
{
    public function up()
    {
        Schema::create('milk_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dailymilk_id')->constrained('daily_milks')->onDelete('cascade');
            $table->date('date');
            $table->decimal('liter', 8, 2);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('milk_entries');
    }
}

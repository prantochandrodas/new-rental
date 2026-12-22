<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMilkAdjustEntriesTable extends Migration
{
    public function up()
    {
        Schema::create('milk_adjust_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('milkstockadjusts_id')->constrained('milkstockadjusts')->onDelete('cascade');
            $table->foreignId('product_items_id')->constrained('product_items')->onDelete('cascade');
            $table->decimal('liter_loss', 8, 2);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('milk_adjust_entries');
    }
}

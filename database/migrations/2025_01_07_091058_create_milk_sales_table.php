<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMilkSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('milk_sales', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_number')->unique();
        $table->foreignId('distribution_party_id')->constrained('distribution_parties')->onDelete('cascade');
        $table->foreignId('customer_type_id')->constrained('customer_types')->onDelete('cascade');
        $table->foreignId('product_items_id')->constrained('product_items')->onDelete('cascade');
        $table->decimal('price', 10, 2);
        $table->decimal('liter', 8, 2);
        $table->date('date')->nullable();
        $table->decimal('total_price', 10, 2);
        $table->foreignId('milk_payments_id')->constrained('milk_payments')->onDelete('cascade');
        $table->decimal('payment', 10, 2)->nullable();
        $table->decimal('deu', 10, 2)->nullable();
        $table->tinyInteger('status')->default(1);
        $table->text('note')->nullable();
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
    Schema::table('milk_sales', function (Blueprint $table) {
        $table->dropColumn('invoice_number');
    });
}
}

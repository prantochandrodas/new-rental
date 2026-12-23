<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageToCattelsAndCattelChildren extends Migration
{
    public function up()
    {
        foreach (['cattels', 'cattel_children'] as $name) {
            if (!Schema::hasColumn($name, 'image')) {
                Schema::table($name, function (Blueprint $table) {
                    $table->string('image')->nullable();
                });
            }
        }
    }

    public function down()
    {
        foreach (['cattels', 'cattel_children'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
}

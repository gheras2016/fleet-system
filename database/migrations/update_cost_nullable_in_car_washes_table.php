<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('car_washes', function (Blueprint $table) {
            $table->decimal('cost', 10, 2)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('car_washes', function (Blueprint $table) {
            $table->decimal('cost', 10, 2)->nullable(false)->change();
        });
    }
};

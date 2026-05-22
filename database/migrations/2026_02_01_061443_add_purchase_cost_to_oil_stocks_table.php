<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('oil_stock', function (Blueprint $table) {
        $table->decimal('purchase_cost', 10, 2)->nullable()->after('quantity_liters');
    });
}

public function down()
{
    Schema::table('oil_stock', function (Blueprint $table) {
        $table->dropColumn('purchase_cost');
    });
}

};

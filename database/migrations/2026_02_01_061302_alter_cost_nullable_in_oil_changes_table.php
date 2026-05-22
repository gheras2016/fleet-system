<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('oil_changes', function (Blueprint $table) {
        $table->decimal('cost', 10, 2)->nullable()->change();
    });
}

public function down()
{
    Schema::table('oil_changes', function (Blueprint $table) {
        $table->decimal('cost', 10, 2)->change();
    });
}

};

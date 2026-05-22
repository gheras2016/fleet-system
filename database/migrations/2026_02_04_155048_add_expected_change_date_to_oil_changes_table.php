<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('oil_changes', function (Blueprint $table) {
        $table->date('expected_change_date')->nullable()->after('date');
    });
}

public function down()
{
    Schema::table('oil_changes', function (Blueprint $table) {
        $table->dropColumn('expected_change_date');
    });
}

};

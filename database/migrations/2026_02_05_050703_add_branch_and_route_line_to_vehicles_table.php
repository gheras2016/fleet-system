<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('vehicles', function (Blueprint $table) {
        $table->string('branch')->nullable()->after('operation_card_expiry');
        $table->string('route_line')->nullable()->after('branch');
    });
}

public function down()
{
    Schema::table('vehicles', function (Blueprint $table) {
        $table->dropColumn(['branch', 'route_line']);
    });
}

};

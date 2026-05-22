<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        /*
        |--------------------------------------------------------------------------
        | 1) ربط المركبات بالمشرف الأساسي
        |--------------------------------------------------------------------------
        */
        Schema::table('vehicles', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicles', 'supervisor_id')) {
                $table->unsignedBigInteger('supervisor_id')->nullable()->after('driver_id');
            }

            $table->foreign('supervisor_id')
                  ->references('id')->on('supervisors')
                  ->nullOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 2) ربط الرحلة بالمركبة (vehicle_id)
        |--------------------------------------------------------------------------
        */
        Schema::table('trips', function (Blueprint $table) {
            if (!Schema::hasColumn('trips', 'vehicle_id')) {
                $table->unsignedBigInteger('vehicle_id')->nullable()->after('id');
            }

            $table->foreign('vehicle_id')
                  ->references('id')->on('vehicles')
                  ->nullOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 3) ربط الجدول الوسيط بالمشرف الأساسي
        |--------------------------------------------------------------------------
        */
        Schema::table('trip_supervisors', function (Blueprint $table) {
            if (!Schema::hasColumn('trip_supervisors', 'supervisor_id')) {
                $table->unsignedBigInteger('supervisor_id')->nullable()->after('trip_id');
            }

            $table->foreign('supervisor_id')
                  ->references('id')->on('supervisors')
                  ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeign(['supervisor_id']);
        });

        Schema::table('trips', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
        });

        Schema::table('trip_supervisors', function (Blueprint $table) {
            $table->dropForeign(['supervisor_id']);
        });
    }
};

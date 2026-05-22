<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // vehicles → drivers + cost_centers
        Schema::table('vehicles', function (Blueprint $table) {
            $table->foreign('driver_id')
                ->references('id')->on('drivers')
                ->nullOnDelete();

            $table->foreign('cost_center_id')
                ->references('id')->on('cost_centers')
                ->nullOnDelete();
        });

        // maintenances → vehicles
        Schema::table('maintenances', function (Blueprint $table) {
            $table->foreign('vehicle_id')
                ->references('id')->on('vehicles')
                ->cascadeOnDelete();
        });

        // maintenance_spare_parts → maintenances + spare_parts
        Schema::table('maintenance_spare_parts', function (Blueprint $table) {
            $table->foreign('maintenance_id')
                ->references('id')->on('maintenances')
                ->cascadeOnDelete();

            $table->foreign('spare_part_id')
                ->references('id')->on('spare_parts')
                ->nullOnDelete();
        });

        // maintenance_attachments → maintenances
        Schema::table('maintenance_attachments', function (Blueprint $table) {
            $table->foreign('maintenance_id')
                ->references('id')->on('maintenances')
                ->cascadeOnDelete();
        });

        // oil_changes → vehicles
        Schema::table('oil_changes', function (Blueprint $table) {
            $table->foreign('vehicle_id')
                ->references('id')->on('vehicles')
                ->cascadeOnDelete();
        });

        // car_washes → vehicles
        Schema::table('car_washes', function (Blueprint $table) {
            $table->foreign('vehicle_id')
                ->references('id')->on('vehicles')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeign(['driver_id']);
            $table->dropForeign(['cost_center_id']);
        });

        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
        });

        Schema::table('maintenance_spare_parts', function (Blueprint $table) {
            $table->dropForeign(['maintenance_id']);
            $table->dropForeign(['spare_part_id']);
        });

        Schema::table('maintenance_attachments', function (Blueprint $table) {
            $table->dropForeign(['maintenance_id']);
        });

        Schema::table('oil_changes', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
        });

        Schema::table('car_washes', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
        });
    }
};

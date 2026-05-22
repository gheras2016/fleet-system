<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateAttendancesRemoveVehicleIdAndFixStatus extends Migration
{
    public function up()
    {
        // 1) حذف الـ Foreign Key لو موجود
        DB::statement('ALTER TABLE attendances DROP FOREIGN KEY IF EXISTS attendances_vehicle_id_foreign');

        // 2) حذف أي Index مرتبط بالعمود
        DB::statement('DROP INDEX IF EXISTS attendances_vehicle_id_index ON attendances');
        DB::statement('DROP INDEX IF EXISTS vehicle_id ON attendances');

        // 3) حذف العمود نفسه
        if (Schema::hasColumn('attendances', 'vehicle_id')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropColumn('vehicle_id');
            });
        }

        // 4) تعديل status ليقبل القيم الثلاث
        Schema::table('attendances', function (Blueprint $table) {
            $table->enum('status', ['present', 'absent', 'excused'])
                  ->default('present')
                  ->change();
        });
    }

    public function down()
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');

            $table->enum('status', ['present', 'absent'])
                  ->default('present')
                  ->change();
        });
    }
}

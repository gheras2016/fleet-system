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
        | علاقات جدول الطلاب
        |--------------------------------------------------------------------------
        */
        Schema::table('students', function (Blueprint $table) {
            $table->foreign('classroom_id')
                  ->references('id')->on('classrooms')
                  ->nullOnDelete();

            $table->foreign('vehicle_id')
                  ->references('id')->on('vehicles')
                  ->nullOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | علاقات جدول الغياب
        |--------------------------------------------------------------------------
        */
        Schema::table('attendances', function (Blueprint $table) {
            $table->foreign('student_id')
                  ->references('id')->on('students')
                  ->cascadeOnDelete();

            $table->foreign('vehicle_id')
                  ->references('id')->on('vehicles')
                  ->cascadeOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | علاقات جدول باصات الرحلة
        |--------------------------------------------------------------------------
        */
        Schema::table('trip_buses', function (Blueprint $table) {
            $table->foreign('trip_id')
                  ->references('id')->on('trips')
                  ->cascadeOnDelete();

            $table->foreign('vehicle_id')
                  ->references('id')->on('vehicles')
                  ->cascadeOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | علاقات جدول فصول الرحلة
        |--------------------------------------------------------------------------
        */
        Schema::table('trip_classrooms', function (Blueprint $table) {
            $table->foreign('trip_id')
                  ->references('id')->on('trips')
                  ->cascadeOnDelete();

            $table->foreign('classroom_id')
                  ->references('id')->on('classrooms')
                  ->cascadeOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | علاقات جدول طلاب الرحلة
        |--------------------------------------------------------------------------
        */
        Schema::table('trip_students', function (Blueprint $table) {
            $table->foreign('trip_id')
                  ->references('id')->on('trips')
                  ->cascadeOnDelete();

            $table->foreign('student_id')
                  ->references('id')->on('students')
                  ->cascadeOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | علاقات جدول مشرفي الرحلة
        |--------------------------------------------------------------------------
        */
        Schema::table('trip_supervisors', function (Blueprint $table) {
            $table->foreign('trip_id')
                  ->references('id')->on('trips')
                  ->cascadeOnDelete();
        });
    }

    public function down()
    {
        // هنا نلغي العلاقات عند التراجع
    }
};

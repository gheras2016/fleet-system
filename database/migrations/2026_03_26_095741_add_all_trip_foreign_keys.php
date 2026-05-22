<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    // علاقات جدول الرحلات
    Schema::table('trips', function (Blueprint $table) {
        $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
    });

    // علاقات جدول مركبات الرحلة
    Schema::table('trip_vehicles', function (Blueprint $table) {
        $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
        $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
        $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('set null');
        $table->foreign('supervisor_id')->references('id')->on('supervisors')->onDelete('set null');
    });

    // علاقات جدول المشرفين الإضافيين
    Schema::table('trip_supervisors', function (Blueprint $table) {
        $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
        $table->foreign('supervisor_id')->references('id')->on('supervisors')->onDelete('cascade');
    });

    // علاقات جدول الطلاب
    Schema::table('trip_students', function (Blueprint $table) {
        $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
        $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
    });
}

};

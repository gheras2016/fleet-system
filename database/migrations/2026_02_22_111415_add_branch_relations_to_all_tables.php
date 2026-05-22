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
        | 1) إضافة branch_id للطلاب
        |--------------------------------------------------------------------------
        */
        if (!Schema::hasColumn('students', 'branch_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->unsignedBigInteger('branch_id')->nullable()->after('id');
                $table->foreign('branch_id')->references('id')->on('branches')->cascadeOnDelete();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 2) إضافة branch_id للباصات
        |--------------------------------------------------------------------------
        */
        if (!Schema::hasColumn('vehicles', 'branch_id')) {
            Schema::table('vehicles', function (Blueprint $table) {
                $table->unsignedBigInteger('branch_id')->nullable()->after('id');
                $table->foreign('branch_id')->references('id')->on('branches')->cascadeOnDelete();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 3) إضافة branch_id للمشرفين
        |--------------------------------------------------------------------------
        */
        if (Schema::hasTable('supervisors') && !Schema::hasColumn('supervisors', 'branch_id')) {
            Schema::table('supervisors', function (Blueprint $table) {
                $table->unsignedBigInteger('branch_id')->nullable()->after('id');
                $table->foreign('branch_id')->references('id')->on('branches')->cascadeOnDelete();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 4) إضافة branch_id للسائقين
        |--------------------------------------------------------------------------
        */
        if (Schema::hasTable('drivers') && !Schema::hasColumn('drivers', 'branch_id')) {
            Schema::table('drivers', function (Blueprint $table) {
                $table->unsignedBigInteger('branch_id')->nullable()->after('id');
                $table->foreign('branch_id')->references('id')->on('branches')->cascadeOnDelete();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('students', 'branch_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            });
        }

        if (Schema::hasColumn('vehicles', 'branch_id')) {
            Schema::table('vehicles', function (Blueprint $table) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            });
        }

        if (Schema::hasTable('supervisors') && Schema::hasColumn('supervisors', 'branch_id')) {
            Schema::table('supervisors', function (Blueprint $table) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            });
        }

        if (Schema::hasTable('drivers') && Schema::hasColumn('drivers', 'branch_id')) {
            Schema::table('drivers', function (Blueprint $table) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            });
        }
    }
};

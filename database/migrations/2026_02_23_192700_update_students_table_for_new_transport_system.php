<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateStudentsTableForNewTransportSystem extends Migration
{
    public function up()
    {
        Schema::table('students', function (Blueprint $table) {

            // حذف الأعمدة القديمة
            if (Schema::hasColumn('students', 'classroom_id')) {
                $table->dropForeign(['classroom_id']);
                $table->dropColumn('classroom_id');
            }

            if (Schema::hasColumn('students', 'birth_date')) {
                $table->dropColumn('birth_date');
            }

            // إضافة الأعمدة الجديدة
            if (!Schema::hasColumn('students', 'join_date')) {
                $table->date('join_date')->nullable()->after('district');
            }

            if (!Schema::hasColumn('students', 'status')) {
                $table->enum('status', ['active', 'withdrawn'])
                      ->default('active')
                      ->after('join_date');
            }

            // تعديل نوع الاشتراك (إضافة "عودة فقط")
            if (Schema::hasColumn('students', 'subscription_type')) {
                $table->string('subscription_type')->default('go_return')->change();
            }
        });
    }

    public function down()
    {
        Schema::table('students', function (Blueprint $table) {

            // إعادة الأعمدة القديمة (اختياري)
            $table->unsignedBigInteger('classroom_id')->nullable();
            $table->date('birth_date')->nullable();

            // حذف الأعمدة الجديدة
            $table->dropColumn(['join_date', 'status']);
        });
    }
}

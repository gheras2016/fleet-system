<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('supervisors', function (Blueprint $table) {
            $table->id();

            // بيانات المشرف الأساسية
            $table->string('name');                     // اسم المشرف
            $table->string('identity_number')->unique(); // رقم الهوية
            $table->string('phone')->nullable();        // رقم الجوال
            $table->string('branch');                   // النفل - قرطبة

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('supervisors');
    }
};

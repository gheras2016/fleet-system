<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // بيانات الطالب الأساسية
            $table->string('name');
            $table->enum('gender', ['male', 'female']);
            $table->enum('branch', ['النفل', 'قرطبة']);
            $table->string('stage')->nullable();
            $table->string('grade')->nullable();
            $table->unsignedBigInteger('classroom_id')->nullable();
            $table->string('district')->nullable();
            $table->string('location_url')->nullable();
            $table->date('birth_date')->nullable();

            // بيانات النقل
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->enum('subscription_type', ['go', 'go_return'])->default('go_return');

            // بيانات ولي الأمر
            $table->string('guardian_name')->nullable();
            $table->string('relation')->nullable();
            $table->string('father_phone')->nullable();
            $table->string('mother_phone')->nullable();
            $table->string('extra_phone')->nullable();

            // ملاحظات
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
};

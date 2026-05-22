<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_vehicle', function (Blueprint $table) {
            $table->id();

            // علاقة الطالب
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->onDelete('cascade');

            // علاقة المركبة
            $table->foreignId('vehicle_id')
                  ->constrained('vehicles')
                  ->onDelete('cascade');

            // نوع الرحلة: ذهاب - عودة - الاثنين
            $table->enum('type', ['go', 'return', 'both'])->default('go');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_vehicle');
    }
};

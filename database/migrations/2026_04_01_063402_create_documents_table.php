<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان المستند
            $table->enum('type', ['driver', 'vehicle', 'employee', 'general']); // نوع المستند
            $table->unsignedBigInteger('related_id')->nullable(); // رقم السائق/المركبة/الموظف
            $table->string('file_path'); // مسار الملف
            $table->text('notes')->nullable(); // ملاحظات
            $table->unsignedBigInteger('created_by'); // المستخدم الذي رفع المستند
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
};
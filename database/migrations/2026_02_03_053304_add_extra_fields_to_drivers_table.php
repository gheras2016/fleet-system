<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('drivers', function (Blueprint $table) {

            // صورة السائق
            $table->string('driver_image')->nullable()->after('name');

            // الجنسية
            $table->string('nationality')->nullable()->after('phone');

            // تاريخ الميلاد
            $table->date('birth_date')->nullable()->after('nationality');

            // تاريخ الانضمام
            $table->date('join_date')->nullable()->after('birth_date');

            // حالة السائق
            $table->enum('status', ['active', 'suspended', 'resigned'])
                  ->default('active')
                  ->after('join_date');

            // ملاحظات
            $table->text('notes')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn([
                'driver_image',
                'nationality',
                'birth_date',
                'join_date',
                'status',
                'notes'
            ]);
        });
    }
};

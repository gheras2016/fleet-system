<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('spare_parts', function (Blueprint $table) {

            if (!Schema::hasColumn('spare_parts', 'name')) {
                $table->string('name');
            }

            if (!Schema::hasColumn('spare_parts', 'part_number')) {
                $table->string('part_number')->nullable()->unique();
            }

            if (!Schema::hasColumn('spare_parts', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable();
            }

            if (!Schema::hasColumn('spare_parts', 'quantity')) {
                $table->integer('quantity')->default(0);
            }

            if (!Schema::hasColumn('spare_parts', 'min_quantity')) {
                $table->integer('min_quantity')->default(0);
            }

            if (!Schema::hasColumn('spare_parts', 'unit_price')) {
                $table->decimal('unit_price', 10, 2)->default(0);
            }

            if (!Schema::hasColumn('spare_parts', 'total_value')) {
                $table->decimal('total_value', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('spare_parts', 'location')) {
                $table->string('location')->nullable();
            }

        });
    }

    public function down()
    {
        // حذف الحقول عند الرجوع
        Schema::table('spare_parts', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'part_number',
                'category_id',
                'quantity',
                'min_quantity',
                'unit_price',
                'total_value',
                'location',
            ]);
        });
    }
};

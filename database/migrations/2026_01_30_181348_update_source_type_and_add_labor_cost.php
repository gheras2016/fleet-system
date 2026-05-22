<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // تعديل نوع source_type
        Schema::table('maintenance_spare_parts', function (Blueprint $table) {
            $table->string('source_type', 20)->default('stock')->change();
        });

        // إضافة حقل المصنعية في جدول الصيانة
        Schema::table('maintenances', function (Blueprint $table) {
            if (!Schema::hasColumn('maintenances', 'labor_cost')) {
    $table->decimal('labor_cost', 10, 2)->nullable()->after('type');
}

        });
    }

    public function down()
    {
        Schema::table('maintenance_spare_parts', function (Blueprint $table) {
            // لو كان قبل كده enum أو string أصغر، هنا ترجع للوضع القديم حسب حالتك
            // مثال (عدّل حسب وضعك السابق):
            // $table->enum('source_type', ['stock'])->default('stock')->change();
        });

        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropColumn('labor_cost');
        });
    }
};

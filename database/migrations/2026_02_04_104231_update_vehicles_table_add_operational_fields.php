<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('vehicles', function (Blueprint $table) {

        // تغيير اسم الحقل
        $table->renameColumn('model', 'type');

        // الحقول الجديدة
        $table->string('operational_number')->nullable(); // الرقم التشغيلي
        $table->date('periodic_inspection')->nullable(); // الفحص الدوري
        $table->date('insurance_expiry')->nullable(); // صلاحية التأمين
        $table->date('operation_card_expiry')->nullable(); // بطاقة التشغيل
    });
}

public function down()
{
    Schema::table('vehicles', function (Blueprint $table) {
        $table->renameColumn('type', 'model');

        $table->dropColumn([
            'operational_number',
            'periodic_inspection',
            'insurance_expiry',
            'operation_card_expiry'
        ]);
    });
}

};

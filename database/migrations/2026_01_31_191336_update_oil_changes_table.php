<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('oil_changes', function (Blueprint $table) {

        // استبدال oil_type القديم بـ oil_type_id
        if (Schema::hasColumn('oil_changes', 'oil_type')) {
            $table->dropColumn('oil_type');
        }

        $table->foreignId('oil_type_id')
              ->nullable()
              ->after('mileage_at_change')
              ->constrained('oil_types')
              ->cascadeOnDelete();

        // إضافة الحقول الجديدة
        $table->decimal('oil_quantity_used', 8, 2)
              ->nullable()
              ->after('filter_changed');

        $table->enum('unit', ['liter', 'barrel'])
              ->nullable()
              ->after('oil_quantity_used');

        $table->decimal('oil_quantity_liters', 8, 2)
              ->nullable()
              ->after('unit');
    });
}

public function down()
{
    Schema::table('oil_changes', function (Blueprint $table) {

        $table->dropForeign(['oil_type_id']);
        $table->dropColumn('oil_type_id');

        $table->dropColumn([
            'oil_quantity_used',
            'unit',
            'oil_quantity_liters',
        ]);

        // إعادة الحقل القديم لو احتجت
        $table->string('oil_type')->nullable();
    });
}

};

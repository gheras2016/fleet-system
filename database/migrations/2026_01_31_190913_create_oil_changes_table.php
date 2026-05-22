<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('oil_changes', function (Blueprint $table) {
        $table->id();

        $table->foreignId('vehicle_id')
              ->constrained('vehicles')
              ->cascadeOnDelete();

        $table->foreignId('oil_type_id')
              ->constrained('oil_types')
              ->cascadeOnDelete();

        $table->date('date');                       // تاريخ التغيير
        $table->integer('mileage_at_change');       // العداد عند التغيير

        $table->boolean('filter_changed')->default(false); // هل تم تغيير الفلتر؟

        $table->decimal('oil_quantity_used', 8, 2); // الكمية المدخلة
        $table->enum('unit', ['liter', 'barrel']);  // لتر / برميل
        $table->decimal('oil_quantity_liters', 8, 2); // الكمية المحسوبة باللتر

        $table->decimal('cost', 10, 2)->nullable();
        $table->text('notes')->nullable();

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('oil_changes');
}

};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('oil_changes', function (Blueprint $table) {
            $table->id();

            // العلاقة لاحقاً
            $table->unsignedBigInteger('vehicle_id');

            $table->date('date');
            $table->integer('mileage_at_change');
            $table->string('oil_type')->nullable();
            $table->boolean('filter_changed')->default(false);
            $table->decimal('cost', 10, 2)->default(0);
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oil_changes');
    }
};

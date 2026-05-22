<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_spare_parts', function (Blueprint $table) {
            $table->id();

            // العلاقات لاحقاً
            $table->unsignedBigInteger('maintenance_id');
            $table->unsignedBigInteger('spare_part_id')->nullable();

            $table->string('external_name')->nullable();
            $table->integer('quantity_used');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_price', 10, 2);

            $table->enum('source_type', ['stock', 'purchase']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_spare_parts');
    }
};

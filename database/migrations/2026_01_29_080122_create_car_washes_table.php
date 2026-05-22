<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_washes', function (Blueprint $table) {
            $table->id();

            // العلاقة لاحقاً
            $table->unsignedBigInteger('vehicle_id');

            $table->date('date');
            $table->enum('type', ['manual', 'automatic', 'internal', 'external']);
            $table->decimal('cost', 10, 2)->default(0);
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_washes');
    }
};

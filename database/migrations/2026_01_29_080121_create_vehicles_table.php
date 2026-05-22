<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number')->unique();
            $table->string('model');
            $table->year('year')->nullable();
            $table->string('chassis_number')->nullable();
            $table->string('license_number')->nullable();
            $table->date('license_expiry_date')->nullable();
            $table->integer('current_mileage')->default(0);
            $table->date('purchase_date')->nullable();
            $table->enum('status', ['active', 'inactive', 'sold'])->default('active');

            // العلاقات لاحقاً
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->unsignedBigInteger('cost_center_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();

            // العلاقة لاحقاً
            $table->unsignedBigInteger('vehicle_id');

            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open');
            $table->enum('type', ['scheduled', 'emergency', 'internal', 'external'])->default('internal');

            $table->text('problem_description')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('work_done')->nullable();

            $table->decimal('labor_cost', 10, 2)->default(0);
            $table->decimal('external_cost', 10, 2)->default(0);
            $table->decimal('spare_parts_cost', 10, 2)->default(0);
            $table->decimal('total_cost', 10, 2)->default(0);

            $table->timestamp('requested_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->text('problem_description')->nullable()->change();
            $table->text('diagnosis')->nullable()->change();
            $table->text('work_done')->nullable()->change();

            $table->decimal('labor_cost', 10, 2)->nullable()->change();
            $table->decimal('spare_parts_cost', 10, 2)->nullable()->change();
            $table->decimal('total_cost', 10, 2)->nullable()->change();

            $table->dateTime('requested_at')->nullable()->change();
            $table->dateTime('completed_at')->nullable()->change();
        });
    }

    public function down()
    {
        // ترجع للوضع القديم لو داير
    }
};

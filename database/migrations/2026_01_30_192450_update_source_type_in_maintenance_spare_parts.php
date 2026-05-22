<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('maintenance_spare_parts', function (Blueprint $table) {
            $table->enum('source_type', ['stock', 'external'])
                  ->default('stock')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance_spare_parts', function (Blueprint $table) {
            $table->enum('source_type', ['stock', 'purchase'])
                  ->default('stock')
                  ->change();
        });
    }
};

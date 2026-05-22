<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('oil_stock', function (Blueprint $table) {
        $table->id();
        $table->foreignId('oil_type_id')->constrained('oil_types')->cascadeOnDelete();
        $table->integer('quantity_liters');
        $table->string('source')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('oil_stock');
}

};

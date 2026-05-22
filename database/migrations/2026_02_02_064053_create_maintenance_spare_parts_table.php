<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
{
    Schema::create('maintenance_spare_parts', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('maintenance_id');
        $table->unsignedBigInteger('spare_part_id');

        $table->integer('quantity_used')->default(1);
        $table->decimal('unit_price', 10, 2)->default(0);
        $table->decimal('total', 12, 2)->default(0);

        $table->timestamps();

        $table->foreign('maintenance_id')->references('id')->on('maintenances')->onDelete('cascade');
        $table->foreign('spare_part_id')->references('id')->on('spare_parts')->onDelete('cascade');
    });
}

};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('trip_vehicles', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('trip_id');
        $table->unsignedBigInteger('vehicle_id');
        $table->unsignedBigInteger('driver_id')->nullable();
        $table->unsignedBigInteger('supervisor_id')->nullable();

        $table->integer('students_count')->nullable();
        $table->string('stage')->nullable();
        $table->string('grade')->nullable();
        $table->text('notes')->nullable();

        $table->timestamps();
    });
}

};

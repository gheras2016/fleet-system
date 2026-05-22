<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('trip_supervisors', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('trip_id');
        $table->unsignedBigInteger('supervisor_id');

        $table->string('role')->nullable();
        $table->string('name')->nullable();
        $table->string('phone')->nullable();

        $table->timestamps();
    });
}

};

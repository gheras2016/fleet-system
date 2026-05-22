<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('trips', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('branch_id');
        $table->enum('type', ['mission', 'school']);

        $table->string('title')->nullable();
        $table->string('destination')->nullable();

        $table->dateTime('start_time')->nullable();
        $table->dateTime('end_time')->nullable();

        $table->enum('status', ['scheduled', 'ongoing', 'completed'])
              ->default('scheduled');

        $table->text('notes')->nullable();

        $table->timestamps();
    });
}

};

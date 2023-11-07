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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->integer('ref_id')->nullable();
            $table->string('name');
            $table->string('acronym');
            $table->integer('icon_url');
            $table->unsignedBigInteger('priority_id');
            $table->integer('range_time');
            $table->integer('input_location')->nullable();
            $table->integer('input_file')->nullable();
            $table->integer('input_number_plate')->nullable();
            $table->integer('input_driver_code')->nullable();
            $table->integer('status')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

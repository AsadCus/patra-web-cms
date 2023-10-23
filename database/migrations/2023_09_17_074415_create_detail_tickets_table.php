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
        Schema::create('detail_tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id');
            $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('subject');
            $table->text('content');
            $table->string('location')->nullable();
            $table->string('location_details')->nullable();
            $table->string('lat')->nullable();
            $table->string('long')->nullable();
            $table->integer('province_id')->nullable();
            $table->unsignedBigInteger('file_upload_id')->nullable();
            $table->foreign('file_upload_id')->references('id')->on('file_uploads')->onDelete('cascade');
            $table->string('number_plate')->nullable();
            $table->string('driver_code')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_tickets');
    }
};

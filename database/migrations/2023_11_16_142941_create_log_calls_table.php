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
        Schema::create('log_calls', function (Blueprint $table) {
            $table->id();
            $table->integer('duration')->nullable();
            $table->dateTime('start_time')->nullable();
            $table->dateTime('answered_time')->nullable();
            $table->dateTime('end_time')->nullable();
            $table->string('reason')->nullable();
            $table->string('from_number');
            $table->string('to_number')->nullable();
            $table->string('from_dn')->nullable();
            $table->string('to_dn')->nullable();
            $table->string('dial_number')->nullable();
            $table->string('reason_change')->nullable();
            $table->string('final_number')->nullable();
            $table->string('final_dn')->nullable();
            $table->integer('log_auth_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_calls');
    }
};

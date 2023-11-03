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
        Schema::create('history_calls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('pemohon_id')->nullable();
            $table->string('call_type_text');
            $table->string('to_number');
            $table->string('from_number');
            $table->string('duration');
            $table->dateTime('call_start_time_local');
            $table->dateTime('call_end_time_local');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_calls');
    }
};

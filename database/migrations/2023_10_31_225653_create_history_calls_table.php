<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('history_calls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('call_id')->nullable();
            $table->unsignedBigInteger('pemohon_id')->nullable();
            $table->string('status');
            $table->string('dn');
            $table->string('queue_name');
            $table->string('queue_number')->nullable();
            $table->string('ep');
            $table->string('rec')->nullable();
            $table->string('for')->nullable();
            $table->integer('aktif')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('history_calls');
    }
};

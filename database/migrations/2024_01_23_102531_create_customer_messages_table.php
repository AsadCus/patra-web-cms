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
        Schema::create('customer_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->text('customer_message_id');
            $table->text('type')->nullable();
            $table->text('room_id')->nullable();
            $table->text('sender_id')->nullable();
            $table->text('participant_id')->nullable();
            $table->text('participant_type')->nullable();
            $table->text('organization_id')->nullable();
            $table->text('name')->nullable();
            $table->text('url')->nullable();
            $table->text('text')->nullable();
            $table->text('status')->nullable();
            $table->date('read_at')->nullable();
            $table->int('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_messages');
    }
};

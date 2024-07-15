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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->text('customer_id');
            $table->text('name')->nullable();
            $table->text('description')->nullable();
            $table->text('status')->nullable();
            $table->text('channel')->nullable();
            $table->text('organization_id')->nullable();
            $table->text('account_uniq_id')->nullable();
            $table->text('channel_integration_id')->nullable();
            $table->text('avatar')->nullable();
            $table->date('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};

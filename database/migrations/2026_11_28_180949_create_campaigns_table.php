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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('max_participants'); // Soft cap (GM can exceed)
            $table->text('description')->nullable();
            $table->string('join_mode')->default('application');
            $table->string('recruitment_status')->default('open');
            $table->string('status')->default('preparation');
            $table->json('settings')->nullable(); // House rules & campaign preferences
            $table->json('campaign_visibility_settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};

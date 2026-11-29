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
            $table->integer('max_participants'); // Soft cap (GM can exceed)
            $table->text('description')->nullable();
            $table->enum('join_mode', ['open', 'first_come_first_serve', 'application'])->default('application');
            $table->enum('recruitment_status', ['open', 'waitlist_only', 'closed'])->default('open');
            $table->enum('status', ['preparation','active', 'hiatus', 'completed', 'stopped'])->default('preparation');
            $table->json('settings')->nullable(); // House rules & campaign preferences
            $table->timestamps();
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

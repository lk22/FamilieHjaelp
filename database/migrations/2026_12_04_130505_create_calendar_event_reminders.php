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
        Schema::create('calendar_event_reminders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('calendar_event_id');
            $table->foreign('calendar_event_id')->references('id')->on('calendar_events')->onDelete('cascade');
            $table->unsignedBigInteger('remindee_id');
            $table->foreign('remindee_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('reminder_time');
            $table->string('reminder_method');
            $table->datetime('send_at')->index('send_at_index');
            $table->boolean('is_sent')->default(false)->index('is_sent_index');
            $table->datetime('sent_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_event_reminders');
    }
};

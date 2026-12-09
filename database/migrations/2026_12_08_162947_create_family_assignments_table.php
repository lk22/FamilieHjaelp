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
        Schema::create('family_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('locale');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('family_id');
            $table->unsignedBigInteger('calendar_event_id'); // caelndar
            $table->unsignedBigInteger('assigned_member_id');
            $table->foreignIdFor(\App\Models\User::class, 'user_id')->constrained();
            $table->foreignIdFor(\App\Models\Family::class, 'family_id')->constrained();
            $table->foreignIdFor(\App\Models\CalendarEvent::class, 'calendar_event_id')->constrained();
            $table->foreignIdFor(\App\Models\User::class, 'assigned_member_id')->constrained();
            $table->string('title');
            $table->text('description');
            $table->boolean('is_completed');
            $table->boolean('is_archived');
            $table->boolean('is_important');
            $table->datetime('completed_at');
            $table->datetime('archived_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_assignments');
    }
};

<?php

use App\Models\CalendarEvent;
use App\Models\Family;
use App\Models\User;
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
            $table->string('locale')->default('da');
            $table->foreignIdFor(User::class, 'user_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Family::class, 'family_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(CalendarEvent::class, 'calendar_event_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'assigned_member_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->boolean('is_archived')->default(false);
            $table->boolean('is_important')->default(false);
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('archived_at')->nullable();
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

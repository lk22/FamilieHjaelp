<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\CalendarEventReminder;
use App\Models\CalendarEventAttendee;
use App\Models\Note;
use App\Models\User;
use App\Models\Family;
use App\Models\FamilyMember;

class CalendarEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'family_id',
        'tagged_family_member_id',
        'title',
        'slug',
        'start_datetime',
        'end_datetime',
        'is_all_day',
        'category_id',
        'color_code',
        'location',
        'has_reminder',
        'reminder_minutes_before',
        'is_recurring',
        'recurrence_pattern',
        'is_archived',
        'assigned_note_id'
    ];

    public $timestamps = true;

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBetween($query, $start, $end)
    {
        return $query->whereBetween('start_datetime', [$start, $end]);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function taggedFamilyMember(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'tagged_family_member_id');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(CalendarEventReminder::class, 'calendar_event_id', 'id');
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(CalendarEventAttendee::class, 'calendar_event_id', 'id');
    }

    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class, 'assigned_note_id', 'id');
    }
    public function scopeToday($query)
    {
        return $query->whereDate('start_datetime', now()->toDateString());
    }
}

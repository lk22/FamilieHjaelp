<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\CalendarEventReminder;
use App\Models\Profile;
use App\Models\Note;

class CalendarEvent extends Model
{
    protected $fillable = [
        'user_id',
        'family_id',
        'tagged_family_member_id',
        'title',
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
        'is_archived'
    ];

    public $timestamps = true;

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
    ];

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

    public function reminders(): HasMany
    {
        return $this->hasMany(CalendarEventReminder::class, 'calendar_event_id', 'id');
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(Profile::class, 'calendar_event_id', 'id');
    }

    public function note()
    {
        return $this->belongsTo(Note::class, 'assigned_note_id', 'id');
    }
}

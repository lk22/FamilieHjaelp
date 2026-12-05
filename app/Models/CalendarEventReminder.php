<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\CalendarEvent;

class CalendarEventReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'calendar_event_id',
        'reminder_time',
        'reminder_method',
        'send_at',
        'is_sent',
        'sent_at',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'send_at' => 'datetime',
        'is_sent' => 'boolean',
        'sent_at' => 'datetime',
    ];

    protected $dates = [
        'send_at',
        'sent_at',
        'created_at',
        'updated_at',
    ];

    public function calendarEvent(): BelongsTo
    {
        return $this->belongsTo(CalendarEvent::class);
    }

    public function isSent(): bool
    {
        return $this->is_sent;
    }
}

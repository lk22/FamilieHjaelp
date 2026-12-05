<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalendarEventAttendee extends Model
{
    use HasFactory;

    protected $fillable = [
        'calendar_event_id',
        'family_member_id',
        'response_status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function calendarEvent(): BelongsTo
    {
        return $this->belongsTo(CalendarEvent::class);
    }

    public function familyMember(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class);
    }

    /**
     * Check if attendee has accepted
     */
    public function hasAccepted(): bool
    {
        return $this->response_status === 'accepted';
    }

    /**
     * Check if attendee has declined
     */
    public function hasDeclined(): bool
    {
        return $this->response_status === 'declined';
    }

    /**
     * Check if attendee is tentative
     */
    public function isTentative(): bool
    {
        return $this->response_status === 'tentative';
    }

    /**
     * Check if response is pending
     */
    public function isPending(): bool
    {
        return $this->response_status === 'pending';
    }
}

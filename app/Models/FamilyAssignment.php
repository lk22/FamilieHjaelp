<?php

namespace App\Models;

use App\Policies\AssignmentPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(AssignmentPolicy::class)]
class FamilyAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'locale',
        'user_id',
        'family_id',
        'calendar_event_id',
        'assigned_member_id',
        'title',
        'description',
        'is_completed',
        'is_archived',
        'is_important',
        'completed_at',
        'archived_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'is_archived' => 'boolean',
        'is_important' => 'boolean',
        'completed_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function calendarEvent(): BelongsTo
    {
        return $this->belongsTo(CalendarEvent::class);
    }

    public function assignedMember(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_member_id');
    }

    public function scopeFamilyId($query, $familyId) {
        return $query->where('family_id', $familyId);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\FamilyChild;
use App\Models\FamilyMember;
use App\Models\Note;
use App\Models\CalendarEvent;
use App\Models\Assignment;

class Family extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id',
        'name',
        'family_size',
        'children_count',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $guarded = ['id'];
    protected $hidden = ['id'];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function members(): HasMany
    {
        return $this->hasMany(FamilyMember::class, 'family_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'family_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(FamilyChild::class, 'family_id');
    }

    public function calendarEvents(): HasMany
    {
        return $this->hasMany(CalendarEvent::class, 'family_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(FamilyAssignment::class, 'family_id');
    }
}

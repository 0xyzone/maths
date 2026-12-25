<?php

namespace App\Models;

use App\Events\SchoolDataUpdated;
use App\Models\Concerns\LogsModelActivity;
use App\Services\PanelNotificationService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Participant extends Model
{
    use HasFactory, LogsModelActivity;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'school_id',
        'name',
        'grade',
        'date_of_birth',
        'age',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'age' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Participant $participant): void {
            self::dispatchParticipantNotification($participant, 'created');
        });

        static::updated(function (Participant $participant): void {
            self::dispatchParticipantNotification($participant, 'updated');
        });

        static::saved(function (Participant $participant): void {
            SchoolDataUpdated::dispatchSafely((int) $participant->school_id, 'participant');
        });

        static::deleted(function (Participant $participant): void {
            SchoolDataUpdated::dispatchSafely((int) $participant->school_id, 'participant');
            self::dispatchParticipantNotification($participant, 'deleted');
        });
    }

    protected static function dispatchParticipantNotification(Participant $participant, string $action): void
    {
        $school = $participant->school;
        if (! $school instanceof School) {
            return;
        }

        if (auth('school')->check() && ! auth('web')->check()) {
            PanelNotificationService::schoolParticipantChanged($school, $participant, $action);

            return;
        }

        if (auth('web')->check()) {
            $verb = match ($action) {
                'created' => 'added',
                'deleted' => 'removed',
                default => 'updated',
            };

            PanelNotificationService::adminUpdatedSchoolOrParticipant(
                $school,
                "An administrator {$verb} student {$participant->name}.",
            );
        }
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function contacts(): MorphMany
    {
        return $this->morphMany(Contact::class, 'contactable')->orderByDesc('is_primary');
    }

    public function exhibitorAssignments(): BelongsToMany
    {
        return $this->belongsToMany(EventExhibitor::class, 'event_exhibitor_participant', 'participant_id', 'event_exhibitor_id')
            ->withTimestamps();
    }

    public function getResolvedAgeAttribute(): ?int
    {
        if ($this->date_of_birth !== null) {
            return $this->date_of_birth->age;
        }

        return $this->age;
    }
}

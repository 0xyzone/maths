<?php

namespace App\Models;

use App\Events\SchoolDataUpdated;
use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Validation\ValidationException;

class EventExhibitor extends Model
{
    use HasFactory, LogsModelActivity;

    public const string CHECK_IN_REGISTERED = 'registered';

    public const string CHECK_IN_CHECKED_IN = 'checked_in';

    public const string CHECK_IN_ABSENT = 'absent';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'school_id',
        'event_payment_id',
        'is_complimentary',
        'booth_number',
        'zone',
        'exhibit_title',
        'category',
        'abstract',
        'equipment_notes',
        'check_in_status',
        'checked_in_at',
        'attached_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_complimentary' => 'boolean',
            'checked_in_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (EventExhibitor $exhibitor): void {
            if ($exhibitor->is_complimentary) {
                return;
            }

            $hasVerifiedPayment = EventPayment::query()
                ->where('event_id', $exhibitor->event_id)
                ->where('school_id', $exhibitor->school_id)
                ->where('status', EventPayment::STATUS_VERIFIED)
                ->when(
                    filled($exhibitor->event_payment_id),
                    fn ($q) => $q->whereKey($exhibitor->event_payment_id)
                )
                ->exists();

            if (! $hasVerifiedPayment) {
                throw ValidationException::withMessages([
                    'school_id' => 'This school cannot be attached as an exhibitor until a payment is verified (or Complimentary/Fee Waived is enabled).',
                ]);
            }
        });

        static::saved(function (EventExhibitor $exhibitor): void {
            SchoolDataUpdated::dispatchSafely((int) $exhibitor->school_id, 'exhibitor');
        });

        static::deleted(function (EventExhibitor $exhibitor): void {
            SchoolDataUpdated::dispatchSafely((int) $exhibitor->school_id, 'exhibitor');
        });
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(EventPayment::class, 'event_payment_id');
    }

    public function attachedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attached_by');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'event_exhibitor_participant', 'event_exhibitor_id', 'participant_id')
            ->withTimestamps();
    }
}

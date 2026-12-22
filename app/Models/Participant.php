<?php

namespace App\Models;

use App\Events\SchoolDataUpdated;
use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        static::saved(function (Participant $participant): void {
            SchoolDataUpdated::dispatchSafely((int) $participant->school_id, 'participant');
        });

        static::deleted(function (Participant $participant): void {
            SchoolDataUpdated::dispatchSafely((int) $participant->school_id, 'participant');
        });
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function contacts(): MorphMany
    {
        return $this->morphMany(Contact::class, 'contactable')->orderByDesc('is_primary');
    }

    public function getResolvedAgeAttribute(): ?int
    {
        if ($this->date_of_birth !== null) {
            return $this->date_of_birth->age;
        }

        return $this->age;
    }
}

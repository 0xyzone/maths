<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory, LogsModelActivity;

    public const string STATUS_DRAFT = 'draft';

    public const string STATUS_OPEN = 'open';

    public const string STATUS_ONGOING = 'ongoing';

    public const string STATUS_COMPLETED = 'completed';

    public const string STATUS_CANCELLED = 'cancelled';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'theme',
        'description',
        'venue',
        'starts_at',
        'ends_at',
        'registration_deadline',
        'exhibitor_fee',
        'currency',
        'max_exhibitors',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'exhibitor_fee' => 'decimal:2',
            'max_exhibitors' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Event $event): void {
            if (blank($event->slug)) {
                $base = Str::slug($event->title);
                $slug = $base;
                $counter = 2;

                while (static::query()->where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$counter}";
                    $counter++;
                }

                $event->slug = $slug;
            }
        });
    }

    public function payments(): HasMany
    {
        return $this->hasMany(EventPayment::class);
    }

    public function paymentMethods(): BelongsToMany
    {
        return $this->belongsToMany(PaymentMethod::class, 'event_payment_method')->withTimestamps();
    }

    public function exhibitors(): HasMany
    {
        return $this->hasMany(EventExhibitor::class);
    }

    public function schools(): BelongsToMany
    {
        return $this->belongsToMany(School::class, 'event_exhibitors')
            ->withPivot([
                'id',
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
            ])
            ->withTimestamps();
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(EventSession::class)->orderBy('starts_at');
    }

    public function staffMembers(): HasMany
    {
        return $this->hasMany(EventStaff::class);
    }
}

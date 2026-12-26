<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory, LogsModelActivity;

    public const string STATUS_DRAFT = 'draft';

    public const string STATUS_OPEN = 'open';

    public const string STATUS_ONGOING = 'ongoing';

    public const string STATUS_COMPLETED = 'completed';

    public const string STATUS_CANCELLED = 'cancelled';

    public const string FEE_BULK = 'bulk';

    public const string FEE_PER_STUDENT = 'per_student';

    public const string FEE_BOTH = 'both';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'logo_path',
        'banner_path',
        'theme',
        'description',
        'venue',
        'starts_at',
        'ends_at',
        'registration_deadline',
        'exhibitor_fee',
        'per_student_fee',
        'fee_type',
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
            'per_student_fee' => 'decimal:2',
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

        static::updating(function (Event $event): void {
            if ($event->isDirty('logo_path')) {
                $oldLogo = $event->getOriginal('logo_path');
                if (filled($oldLogo) && $oldLogo !== $event->logo_path) {
                    static::deleteMediaFile($oldLogo);
                }
            }

            if ($event->isDirty('banner_path')) {
                $oldBanner = $event->getOriginal('banner_path');
                if (filled($oldBanner) && $oldBanner !== $event->banner_path) {
                    static::deleteMediaFile($oldBanner);
                }
            }
        });

        static::deleting(function (Event $event): void {
            static::deleteMediaFile($event->logo_path);
            static::deleteMediaFile($event->banner_path);
        });
    }

    public static function deleteMediaFile(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public function logoUrl(): ?string
    {
        return filled($this->logo_path)
            ? Storage::disk('public')->url($this->logo_path)
            : null;
    }

    public function bannerUrl(): string
    {
        return filled($this->banner_path)
            ? Storage::disk('public')->url($this->banner_path)
            : asset('images/everest-default-banner.jpg');
    }

    public function isPerStudentFee(): bool
    {
        return $this->fee_type === self::FEE_PER_STUDENT;
    }

    public function isBothFee(): bool
    {
        return $this->fee_type === self::FEE_BOTH;
    }

    public function requiresStudentSelection(): bool
    {
        return in_array($this->fee_type, [self::FEE_PER_STUDENT, self::FEE_BOTH], true);
    }

    public function calculateFeeForStudents(int $studentCount): float
    {
        $count = max(0, $studentCount);
        $bulkOrUnitFee = (float) ($this->exhibitor_fee ?? 0);

        if ($this->isBothFee()) {
            $perStudentFee = (float) ($this->per_student_fee ?? 0);

            return round($bulkOrUnitFee + ($count * $perStudentFee), 2);
        }

        if ($this->isPerStudentFee()) {
            return round($count * $bulkOrUnitFee, 2);
        }

        return round($bulkOrUnitFee, 2);
    }

    public function formattedFeeLabel(): string
    {
        $currency = $this->currency ?? 'NPR';
        $amount = (float) ($this->exhibitor_fee ?? 0);

        if ($this->isBothFee()) {
            $perStudent = (float) ($this->per_student_fee ?? 0);
            if ($amount <= 0 && $perStudent <= 0) {
                return 'Free';
            }

            return "{$currency} ".number_format($amount, 0)." (Bulk) + {$currency} ".number_format($perStudent, 0).' / student';
        }

        if ($amount <= 0) {
            return 'Free';
        }

        $formatted = $currency.' '.number_format($amount, 0);

        return $this->isPerStudentFee() ? "{$formatted} / student" : "{$formatted} (Bulk)";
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

    public function ticketTypes(): BelongsToMany
    {
        return $this->belongsToMany(TicketType::class, 'event_ticket_type')
            ->withPivot(['price', 'quantity_limit'])
            ->withTimestamps();
    }

    public function ticketOrders(): HasMany
    {
        return $this->hasMany(TicketOrder::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function liveStreams(): HasMany
    {
        return $this->hasMany(EventLiveStream::class)->orderBy('sort_order')->orderBy('id');
    }

    public function mediaItems(): HasMany
    {
        return $this->hasMany(EventMedia::class)->orderBy('sort_order')->orderByDesc('id');
    }
}

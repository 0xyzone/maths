<?php

namespace App\Models;

use App\Events\SchoolDataUpdated;
use App\Models\Concerns\LogsModelActivity;
use App\Services\PanelNotificationService;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class School extends Authenticatable implements FilamentUser
{
    use HasFactory, LogsModelActivity, Notifiable;

    public const STATUS_PENDING_VERIFICATION = 'pending_verification';

    public const STATUS_PENDING_APPROVAL = 'pending_approval';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => self::STATUS_APPROVED,
        'max_participants' => 50,
        'registration_locked' => false,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'address',
        'website',
        'logo',
        'pending_logo',
        'email',
        'password',
        'is_active',
        'status',
        'email_verified_at',
        'approved_at',
        'rejected_reason',
        'max_participants',
        'registration_locked',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'max_participants' => 'integer',
            'registration_locked' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (School $school): void {
            if ($school->isDirty('logo')) {
                $oldLogo = $school->getOriginal('logo');
                if (filled($oldLogo) && $oldLogo !== $school->logo && $oldLogo !== $school->pending_logo) {
                    static::deleteLogoFile($oldLogo);
                }
            }

            if ($school->isDirty('pending_logo')) {
                $oldPending = $school->getOriginal('pending_logo');
                if (filled($oldPending) && $oldPending !== $school->pending_logo && $oldPending !== $school->logo) {
                    static::deleteLogoFile($oldPending);
                }
            }
        });

        static::deleting(function (School $school): void {
            static::deleteLogoFile($school->logo);

            if ($school->pending_logo !== $school->logo) {
                static::deleteLogoFile($school->pending_logo);
            }
        });

        static::saved(function (School $school): void {
            SchoolDataUpdated::dispatchSafely((int) $school->getKey(), 'school');
        });

        static::updated(function (School $school): void {
            if (! auth('web')->check() || $school->wasChanged('status') || $school->wasChanged('pending_logo')) {
                return;
            }

            if ($school->wasChanged('registration_locked')) {
                PanelNotificationService::schoolStatusOrAccessUpdated(
                    $school,
                    $school->registration_locked ? 'Student Edits Locked' : 'Student Edits Unlocked',
                    $school->registration_locked
                        ? 'An administrator locked student additions and edits for your school.'
                        : 'An administrator unlocked student additions and edits for your school.',
                    $school->registration_locked ? 'warning' : 'success',
                );

                return;
            }

            if ($school->wasChanged('is_active')) {
                PanelNotificationService::schoolStatusOrAccessUpdated(
                    $school,
                    $school->is_active ? 'Portal Access Activated' : 'Portal Access Deactivated',
                    $school->is_active
                        ? 'Your /school portal login access has been activated by an administrator.'
                        : 'Your /school portal login access has been deactivated by an administrator.',
                    $school->is_active ? 'success' : 'warning',
                );

                return;
            }

            if ($school->wasChanged(['name', 'email', 'website', 'address', 'max_participants', 'logo'])) {
                PanelNotificationService::adminUpdatedSchoolOrParticipant(
                    $school,
                    'An administrator updated your school profile or registration settings.',
                );
            }
        });
    }

    public static function deleteLogoFile(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public function approvePendingLogo(): void
    {
        if (blank($this->pending_logo)) {
            return;
        }

        $this->update([
            'logo' => $this->pending_logo,
            'pending_logo' => null,
        ]);
    }

    public function rejectPendingLogo(): void
    {
        if (blank($this->pending_logo)) {
            return;
        }

        $this->update([
            'pending_logo' => null,
        ]);
    }

    public function hasRole(mixed ...$args): bool
    {
        return false;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'school'
            && $this->is_active
            && $this->status === self::STATUS_APPROVED;
    }

    public function canManageParticipants(): bool
    {
        return $this->is_active
            && $this->status === self::STATUS_APPROVED
            && ! $this->registration_locked;
    }

    public function hasReachedParticipantLimit(): bool
    {
        return $this->participants()->count() >= ($this->max_participants ?? 50);
    }

    public function contacts(): MorphMany
    {
        return $this->morphMany(Contact::class, 'contactable')->orderByDesc('is_primary');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function eventPayments(): HasMany
    {
        return $this->hasMany(EventPayment::class);
    }

    public function eventExhibitors(): HasMany
    {
        return $this->hasMany(EventExhibitor::class);
    }
}

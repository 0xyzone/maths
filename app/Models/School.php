<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class School extends Authenticatable implements FilamentUser
{
    use HasFactory, LogsModelActivity, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'address',
        'website',
        'logo',
        'email',
        'password',
        'is_active',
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
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'school' && $this->is_active;
    }

    public function contacts(): MorphMany
    {
        return $this->morphMany(Contact::class, 'contactable')->orderByDesc('is_primary');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }
}

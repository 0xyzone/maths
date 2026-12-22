<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Contact extends Model
{
    use HasFactory, LogsModelActivity;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'contactable_type',
        'contactable_id',
        'relation',
        'name',
        'phone',
        'alt_phone',
        'email',
        'is_primary',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (Contact $contact): void {
            if (! $contact->is_primary || blank($contact->contactable_type) || blank($contact->contactable_id)) {
                return;
            }

            static::query()
                ->where('contactable_type', $contact->contactable_type)
                ->where('contactable_id', $contact->contactable_id)
                ->where('id', '!=', $contact->id)
                ->where('is_primary', true)
                ->update(['is_primary' => false]);
        });
    }

    public function contactable(): MorphTo
    {
        return $this->morphTo();
    }
}

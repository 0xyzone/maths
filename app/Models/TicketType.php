<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketType extends Model
{
    use HasFactory, LogsModelActivity;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'name',
        'description',
        'price',
        'currency',
        'quantity_limit',
        'sale_starts_at',
        'sale_ends_at',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quantity_limit' => 'integer',
            'sale_starts_at' => 'datetime',
            'sale_ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (TicketType $ticketType): void {
            if (filled($ticketType->event_id)) {
                $ticketType->events()->syncWithoutDetaching([$ticketType->event_id]);
            }
        });
    }

    public function effectivePrice(?Event $event = null): float
    {
        $pivot = $this->resolvePivot($event);
        if ($pivot && $pivot->price !== null) {
            return (float) $pivot->price;
        }

        return (float) ($this->price ?? 0);
    }

    public function effectiveQuantityLimit(?Event $event = null): ?int
    {
        $pivot = $this->resolvePivot($event);
        if ($pivot && $pivot->quantity_limit !== null) {
            return (int) $pivot->quantity_limit;
        }

        return $this->quantity_limit !== null ? (int) $this->quantity_limit : null;
    }

    public function soldCount(?int $eventId = null): int
    {
        $resolvedEventId = $eventId ?? $this->pivot?->event_id ?? $this->event_id;

        return (int) $this->orders()
            ->when($resolvedEventId !== null, fn ($q) => $q->where('event_id', $resolvedEventId))
            ->whereIn('status', [TicketOrder::STATUS_PENDING, TicketOrder::STATUS_VERIFIED])
            ->sum('quantity');
    }

    public function availableQuantity(?int $eventId = null): ?int
    {
        $resolvedEventId = $eventId ?? ($this->pivot?->event_id ? (int) $this->pivot->event_id : null);
        $pivot = $this->resolvePivot($resolvedEventId !== null ? new Event(['id' => $resolvedEventId]) : null);
        if ($pivot === null && $resolvedEventId !== null) {
            $pivot = $this->events()->where('events.id', $resolvedEventId)->first()?->pivot;
        }

        $limit = $pivot && $pivot->quantity_limit !== null
            ? (int) $pivot->quantity_limit
            : ($this->quantity_limit !== null ? (int) $this->quantity_limit : null);

        if ($limit === null) {
            return null;
        }

        return max(0, $limit - $this->soldCount($resolvedEventId));
    }

    public function isOnSale(?int $eventId = null): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();
        if ($this->sale_starts_at && $now->lt($this->sale_starts_at)) {
            return false;
        }

        if ($this->sale_ends_at && $now->gt($this->sale_ends_at)) {
            return false;
        }

        $available = $this->availableQuantity($eventId);

        return $available === null || $available > 0;
    }

    public function formattedPrice(?Event $event = null): string
    {
        $amount = $this->effectivePrice($event);
        if ($amount <= 0) {
            return 'Free';
        }

        return ($this->currency ?? 'NPR').' '.number_format($amount, 0);
    }

    protected function resolvePivot(?Event $event = null): ?object
    {
        if ($this->pivot !== null) {
            if ($event === null || (int) $this->pivot->event_id === (int) $event->getKey()) {
                return $this->pivot;
            }
        }

        if ($event !== null) {
            return $this->events()
                ->where('events.id', $event->getKey())
                ->first()?->pivot;
        }

        return null;
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_ticket_type')
            ->withPivot(['price', 'quantity_limit'])
            ->withTimestamps();
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(TicketOrder::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}

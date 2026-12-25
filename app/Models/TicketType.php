<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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

    public function soldCount(): int
    {
        return (int) $this->orders()
            ->whereIn('status', [TicketOrder::STATUS_PENDING, TicketOrder::STATUS_VERIFIED])
            ->sum('quantity');
    }

    public function availableQuantity(): ?int
    {
        if ($this->quantity_limit === null) {
            return null;
        }

        return max(0, $this->quantity_limit - $this->soldCount());
    }

    public function isOnSale(): bool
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

        $available = $this->availableQuantity();

        return $available === null || $available > 0;
    }

    public function formattedPrice(): string
    {
        $amount = (float) ($this->price ?? 0);
        if ($amount <= 0) {
            return 'Free';
        }

        return ($this->currency ?? 'NPR').' '.number_format($amount, 0);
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

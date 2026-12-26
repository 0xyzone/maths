<?php

namespace App\Models;

use App\Events\TicketAvailabilityUpdated;
use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketOrder extends Model
{
    use HasFactory, LogsModelActivity;

    public const string STATUS_PENDING = 'pending';

    public const string STATUS_VERIFIED = 'verified';

    public const string STATUS_REJECTED = 'rejected';

    public const string STATUS_CANCELLED = 'cancelled';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'ticket_type_id',
        'payment_method_id',
        'order_code',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'quantity',
        'unit_price',
        'total_amount',
        'payment_method',
        'reference_number',
        'receipt_path',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TicketOrder $order): void {
            if (blank($order->order_code)) {
                do {
                    $code = 'ORD-'.strtoupper(Str::random(8));
                } while (static::query()->where('order_code', $code)->exists());

                $order->order_code = $code;
            }
        });

        static::updating(function (TicketOrder $order): void {
            if ($order->isDirty('receipt_path')) {
                $old = $order->getOriginal('receipt_path');
                if (filled($old) && $old !== $order->receipt_path) {
                    static::deleteReceiptFile($old);
                }
            }
        });

        static::deleting(function (TicketOrder $order): void {
            static::deleteReceiptFile($order->receipt_path);
        });

        static::saved(function (TicketOrder $order): void {
            TicketAvailabilityUpdated::dispatchSafely($order->event_id);
        });

        static::deleted(function (TicketOrder $order): void {
            TicketAvailabilityUpdated::dispatchSafely($order->event_id);
        });
    }

    public static function deleteReceiptFile(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    /**
     * Issue missing Ticket records up to $this->quantity.
     *
     * @param  array<int, string>  $holderNames
     * @return Collection<int, Ticket>
     */
    public function issueTickets(array $holderNames = [], ?int $issuedBy = null): Collection
    {
        $existingCount = $this->tickets()->count();
        $needed = max(0, $this->quantity - $existingCount);

        for ($i = 0; $i < $needed; $i++) {
            $index = $existingCount + $i;
            $holder = trim((string) ($holderNames[$index] ?? '')) ?: $this->buyer_name;

            Ticket::create([
                'event_id' => $this->event_id,
                'ticket_type_id' => $this->ticket_type_id,
                'ticket_order_id' => $this->getKey(),
                'holder_name' => $holder,
                'holder_email' => $this->buyer_email,
                'status' => Ticket::STATUS_VALID,
                'issued_by' => $issuedBy,
            ]);
        }

        return $this->tickets()->get();
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}

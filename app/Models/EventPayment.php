<?php

namespace App\Models;

use App\Events\SchoolDataUpdated;
use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class EventPayment extends Model
{
    use HasFactory, LogsModelActivity;

    public const string METHOD_BANK_TRANSFER = 'bank_transfer';

    public const string METHOD_QR_WALLET = 'qr_wallet';

    public const string METHOD_CASH = 'cash';

    public const string METHOD_WAIVED = 'waived';

    public const string STATUS_PENDING = 'pending';

    public const string STATUS_VERIFIED = 'verified';

    public const string STATUS_REJECTED = 'rejected';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'school_id',
        'payment_method_id',
        'amount',
        'student_count',
        'selected_student_ids',
        'currency',
        'payment_method',
        'reference_number',
        'receipt_path',
        'paid_at',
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
            'amount' => 'decimal:2',
            'student_count' => 'integer',
            'selected_student_ids' => 'array',
            'paid_at' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (EventPayment $payment): void {
            if ($payment->isDirty('receipt_path')) {
                $old = $payment->getOriginal('receipt_path');
                if (filled($old) && $old !== $payment->receipt_path) {
                    static::deleteReceiptFile($old);
                }
            }
        });

        static::deleting(function (EventPayment $payment): void {
            static::deleteReceiptFile($payment->receipt_path);
        });

        static::saved(function (EventPayment $payment): void {
            SchoolDataUpdated::dispatchSafely((int) $payment->school_id, 'payment');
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

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}

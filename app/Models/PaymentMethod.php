<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class PaymentMethod extends Model
{
    use HasFactory, LogsModelActivity;

    public const string TYPE_BANK_TRANSFER = 'bank_transfer';

    public const string TYPE_QR_WALLET = 'qr_wallet';

    public const string TYPE_CASH = 'cash';

    public const string TYPE_OTHER = 'other';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'type',
        'is_active',
        'bank_name',
        'account_name',
        'account_number',
        'branch',
        'swift_code',
        'wallet_provider',
        'wallet_id',
        'cash_location',
        'contact_person',
        'details',
        'qr_code_path',
        'instructions',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (PaymentMethod $method): void {
            if ($method->isDirty('qr_code_path')) {
                $old = $method->getOriginal('qr_code_path');
                if (filled($old) && $old !== $method->qr_code_path) {
                    static::deleteQrFile($old);
                }
            }
        });

        static::deleting(function (PaymentMethod $method): void {
            static::deleteQrFile($method->qr_code_path);
        });
    }

    public static function deleteQrFile(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_BANK_TRANSFER => 'Bank Transfer',
            self::TYPE_QR_WALLET => 'QR / Digital Wallet',
            self::TYPE_CASH => 'Cash Desk',
            default => 'Other / Custom',
        };
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_payment_method')->withTimestamps();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(EventPayment::class);
    }
}

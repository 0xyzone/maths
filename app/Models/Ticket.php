<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory, LogsModelActivity;

    public const string STATUS_VALID = 'valid';

    public const string STATUS_USED = 'used';

    public const string STATUS_CANCELLED = 'cancelled';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'ticket_type_id',
        'ticket_order_id',
        'ticket_code',
        'qr_token',
        'holder_name',
        'holder_email',
        'status',
        'issued_by',
        'checked_in_at',
        'checked_in_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket): void {
            if (blank($ticket->ticket_code)) {
                do {
                    $code = 'MTH-'.strtoupper(Str::random(6));
                } while (static::query()->where('ticket_code', $code)->exists());

                $ticket->ticket_code = $code;
            }

            if (blank($ticket->qr_token)) {
                $nonce = Str::random(24);
                $sig = hash_hmac('sha256', "{$ticket->ticket_code}|{$nonce}", (string) config('app.key'));
                $ticket->qr_token = "{$ticket->ticket_code}.{$nonce}.".substr($sig, 0, 24);
            }
        });
    }

    public static function findByScanInput(string $rawInput): ?self
    {
        $trimmed = trim($rawInput);
        if ($trimmed === '') {
            return null;
        }

        // Accept either full qr_token or plain ticket_code
        return static::query()
            ->where('qr_token', $trimmed)
            ->orWhere('ticket_code', strtoupper($trimmed))
            ->with(['event', 'ticketType', 'checkedInBy', 'order'])
            ->first();
    }

    public function qrSvg(int $size = 180): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd,
        );

        return (new Writer($renderer))->writeString($this->qr_token);
    }

    public function qrSvgDataUri(int $size = 240): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode($this->qrSvg($size));
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(TicketOrder::class, 'ticket_order_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }
}

<?php

namespace App\Models;

use App\Events\EventMediaUpdated;
use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventLiveStream extends Model
{
    use HasFactory, LogsModelActivity;

    public const string PLATFORM_YOUTUBE = 'youtube';

    public const string PLATFORM_VIMEO = 'vimeo';

    public const string PLATFORM_TWITCH = 'twitch';

    public const string PLATFORM_HLS = 'hls';

    public const string PLATFORM_IFRAME = 'iframe';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'title',
        'platform',
        'stream_url',
        'is_live',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_live' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (EventLiveStream $stream): void {
            EventMediaUpdated::dispatchSafely($stream->event_id, 'stream');
        });

        static::deleted(function (EventLiveStream $stream): void {
            EventMediaUpdated::dispatchSafely($stream->event_id, 'stream');
        });
    }

    public function isHls(): bool
    {
        return $this->platform === self::PLATFORM_HLS
            || str_contains(strtolower((string) $this->stream_url), '.m3u8');
    }

    public function resolvedEmbedUrl(): string
    {
        $url = trim((string) $this->stream_url);

        if ($url === '') {
            return '';
        }

        // YouTube watch, live, shorts, share, or embed URLs
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|live/|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~i', $url, $m)) {
            return "https://www.youtube.com/embed/{$m[1]}?rel=0&modestbranding=1";
        }

        // Vimeo URLs
        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $url, $m)) {
            return "https://player.vimeo.com/video/{$m[1]}";
        }

        // Twitch channel URLs
        if (preg_match('~twitch\.tv/([A-Za-z0-9_]+)~i', $url, $m) && ! str_contains($url, 'player.twitch.tv')) {
            $host = request()?->getHost() ?: 'localhost';

            return "https://player.twitch.tv/?channel={$m[1]}&parent={$host}";
        }

        return $url;
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}

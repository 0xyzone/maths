<?php

namespace App\Models;

use App\Events\EventMediaUpdated;
use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class EventMedia extends Model
{
    use HasFactory, LogsModelActivity;

    public const string TYPE_IMAGE = 'image';

    public const string TYPE_VIDEO = 'video';

    protected $table = 'event_media';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'title',
        'caption',
        'media_type',
        'file_path',
        'is_published',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (EventMedia $media): void {
            if ($media->isDirty('file_path')) {
                $old = $media->getOriginal('file_path');
                if (filled($old) && $old !== $media->file_path) {
                    static::deleteMediaFile($old);
                }
            }
        });

        static::saved(function (EventMedia $media): void {
            EventMediaUpdated::dispatchSafely($media->event_id, 'gallery');
        });

        static::deleted(function (EventMedia $media): void {
            static::deleteMediaFile($media->file_path);
            EventMediaUpdated::dispatchSafely($media->event_id, 'gallery');
        });
    }

    public static function deleteMediaFile(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    public function isVideo(): bool
    {
        if ($this->media_type === self::TYPE_VIDEO) {
            return true;
        }

        return (bool) preg_match('/\.(mp4|webm|mov|m4v)$/i', (string) $this->file_path);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}

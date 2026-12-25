<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventSession extends Model
{
    use HasFactory, LogsModelActivity;

    public const string TYPE_KEYNOTE = 'keynote';

    public const string TYPE_DEMONSTRATION = 'demonstration';

    public const string TYPE_WORKSHOP = 'workshop';

    public const string TYPE_JUDGING = 'judging';

    public const string TYPE_CEREMONY = 'ceremony';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'title',
        'session_type',
        'speaker_name',
        'zone_or_hall',
        'starts_at',
        'ends_at',
        'description',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}

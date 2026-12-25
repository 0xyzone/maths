<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventStaff extends Model
{
    use HasFactory, LogsModelActivity;

    public const string ROLE_COORDINATOR = 'coordinator';

    public const string ROLE_PRO_MATHEMATICIAN = 'pro_mathematician';

    public const string ROLE_JUDGE = 'judge';

    public const string ROLE_VOLUNTEER = 'volunteer';

    public const string ROLE_OPERATIONS = 'operations';

    /**
     * @var string
     */
    protected $table = 'event_staff';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'user_id',
        'name',
        'role',
        'assigned_zone',
        'phone',
        'email',
        'notes',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

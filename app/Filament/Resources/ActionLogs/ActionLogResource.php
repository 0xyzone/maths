<?php

namespace App\Filament\Resources\ActionLogs;

use App\Filament\Resources\ActionLogs\Pages\ListActionLogs;
use App\Filament\Resources\ActionLogs\Tables\ActionLogsTable;
use BackedEnum;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Spatie\Activitylog\Models\Activity;

class ActionLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Action Logs';

    protected static ?string $modelLabel = 'Action Log';

    protected static ?string $pluralModelLabel = 'Action Logs';

    protected static ?int $navigationSort = 90;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Action Summary')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('causer.name')
                            ->label('Performed By')
                            ->default('System'),
                        TextEntry::make('created_at')
                            ->label('Timestamp')
                            ->dateTime(),
                        TextEntry::make('event')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'created' => 'success',
                                'updated' => 'warning',
                                'deleted' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('subject_type')
                            ->label('Target')
                            ->formatStateUsing(fn (?string $state, Activity $record): string => static::formatSubjectLabel($record)),
                        TextEntry::make('description')
                            ->label('Changes')
                            ->html()
                            ->formatStateUsing(fn (?string $state, Activity $record): HtmlString => static::renderChangesHtml($record))
                            ->columnSpanFull(),
                    ]),

                Section::make('Field Changes')
                    ->columns(2)
                    ->schema([
                        KeyValueEntry::make('attribute_changes.old')
                            ->label('Previous Values')
                            ->getStateUsing(fn (Activity $record): array => static::stringifyMap($record->attribute_changes?->get('old', []))),
                        KeyValueEntry::make('attribute_changes.attributes')
                            ->label('New Values')
                            ->getStateUsing(fn (Activity $record): array => static::stringifyMap($record->attribute_changes?->get('attributes', []))),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return ActionLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActionLogs::route('/'),
        ];
    }

    public static function formatSubjectLabel(Activity $record): string
    {
        if (blank($record->subject_type)) {
            return '—';
        }

        $subject = $record->subject;
        $name = $subject?->getAttribute('name')
            ?? $subject?->getAttribute('title')
            ?? $subject?->getAttribute('email');

        if (blank($name)) {
            $old = $record->attribute_changes?->get('old', []) ?? [];
            $attributes = $record->attribute_changes?->get('attributes', []) ?? [];

            $name = $attributes['name']
                ?? $old['name']
                ?? $attributes['title']
                ?? $old['title']
                ?? $attributes['email']
                ?? $old['email']
                ?? null;
        }

        if (filled($name)) {
            return (string) $name;
        }

        return class_basename($record->subject_type).' #'.$record->subject_id;
    }

    public static function renderChangesHtml(Activity $record): HtmlString
    {
        $items = static::buildChangeItems($record);
        $emptyText = match ($record->event) {
            'created' => 'Record created',
            'deleted' => 'Record deleted',
            'updated' => 'Session / metadata updated',
            default => filled($record->description) ? (string) $record->description : 'No details',
        };

        return new HtmlString(view('filament.action-logs.changes-summary', [
            'items' => $items,
            'emptyText' => $emptyText,
        ])->render());
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function buildChangeItems(Activity $record): array
    {
        $old = $record->attribute_changes?->get('old', []);
        $attributes = $record->attribute_changes?->get('attributes', []);

        $old = is_array($old) ? $old : [];
        $attributes = is_array($attributes) ? $attributes : [];

        $imageFields = ['logo', 'pending_logo'];
        $items = [];

        if ($record->event === 'updated' && $attributes !== []) {
            foreach ($attributes as $field => $newValue) {
                $oldValue = $old[$field] ?? null;
                if ($oldValue === $newValue) {
                    continue;
                }

                $fieldName = (string) $field;
                $label = static::formatFieldName($fieldName);

                if (in_array($fieldName, $imageFields, true)) {
                    $disk = Storage::disk('public');
                    $oldPath = is_string($oldValue) && $oldValue !== '' ? $oldValue : null;
                    $newPath = is_string($newValue) && $newValue !== '' ? $newValue : null;
                    $oldExists = $oldPath !== null && $disk->exists($oldPath);
                    $newExists = $newPath !== null && $disk->exists($newPath);

                    $items[] = [
                        'type' => 'image_diff',
                        'label' => $label,
                        'old_raw' => $oldPath,
                        'new_raw' => $newPath,
                        'old_exists' => $oldExists,
                        'new_exists' => $newExists,
                        'old_url' => $oldExists ? $disk->url($oldPath) : null,
                        'new_url' => $newExists ? $disk->url($newPath) : null,
                    ];

                    continue;
                }

                $items[] = [
                    'type' => 'diff',
                    'label' => $label,
                    'old' => static::formatHumanValue($fieldName, $oldValue),
                    'new' => static::formatHumanValue($fieldName, $newValue),
                ];
            }

            return $items;
        }

        $source = $record->event === 'deleted' ? $old : $attributes;
        if ($source !== []) {
            foreach ($source as $field => $value) {
                if ($value === null || $value === '') {
                    continue;
                }

                $fieldName = (string) $field;
                if (in_array($fieldName, $imageFields, true) && is_string($value)) {
                    $disk = Storage::disk('public');
                    $exists = $disk->exists($value);
                    $items[] = [
                        'type' => 'image_diff',
                        'label' => static::formatFieldName($fieldName),
                        'old_raw' => $record->event === 'deleted' ? $value : null,
                        'new_raw' => $record->event === 'deleted' ? null : $value,
                        'old_exists' => $record->event === 'deleted' ? $exists : false,
                        'new_exists' => $record->event === 'deleted' ? false : $exists,
                        'old_url' => ($record->event === 'deleted' && $exists) ? $disk->url($value) : null,
                        'new_url' => ($record->event !== 'deleted' && $exists) ? $disk->url($value) : null,
                    ];
                } else {
                    $items[] = [
                        'type' => 'single',
                        'label' => static::formatFieldName($fieldName),
                        'value' => static::formatHumanValue($fieldName, $value),
                    ];
                }

                if (count($items) >= 4) {
                    break;
                }
            }
        }

        return $items;
    }

    public static function formatChangeSummary(Activity $record): string
    {
        $old = $record->attribute_changes?->get('old', []);
        $attributes = $record->attribute_changes?->get('attributes', []);

        $old = is_array($old) ? $old : [];
        $attributes = is_array($attributes) ? $attributes : [];

        if ($record->event === 'updated' && $attributes !== []) {
            $parts = [];

            foreach ($attributes as $field => $newValue) {
                $oldValue = $old[$field] ?? null;
                if ($oldValue === $newValue) {
                    continue;
                }

                $parts[] = static::formatFieldName((string) $field)
                    .': '.static::formatAuditValue($oldValue)
                    .' → '.static::formatAuditValue($newValue);
            }

            if ($parts !== []) {
                return implode(' · ', $parts);
            }
        }

        if ($record->event === 'created' && $attributes !== []) {
            $parts = [];

            foreach ($attributes as $field => $value) {
                if ($value === null || $value === '') {
                    continue;
                }

                $parts[] = static::formatFieldName((string) $field).': '.static::formatAuditValue($value);

                if (count($parts) >= 4) {
                    break;
                }
            }

            if ($parts !== []) {
                return 'Created ('.implode(', ', $parts).')';
            }
        }

        if ($record->event === 'deleted' && $old !== []) {
            $parts = [];

            foreach ($old as $field => $value) {
                if ($value === null || $value === '') {
                    continue;
                }

                $parts[] = static::formatFieldName((string) $field).': '.static::formatAuditValue($value);

                if (count($parts) >= 4) {
                    break;
                }
            }

            if ($parts !== []) {
                return 'Deleted ('.implode(', ', $parts).')';
            }
        }

        return filled($record->description) ? $record->description : '—';
    }

    private static function formatFieldName(string $field): string
    {
        return match ($field) {
            'logo' => 'School Logo',
            'pending_logo' => 'Pending Logo',
            'is_active' => 'Portal Login',
            'registration_locked' => 'Participant Edits',
            'max_participants' => 'Participant Limit',
            'status' => 'Approval Status',
            'date_of_birth' => 'Date of Birth',
            'email_verified_at' => 'Email Verified',
            'approved_at' => 'Approved On',
            'rejected_reason' => 'Rejection Reason',
            'is_primary' => 'Contact Priority',
            'alt_phone' => 'Alt. Phone',
            default => ucwords(str_replace('_', ' ', $field)),
        };
    }

    private static function formatHumanValue(string $field, mixed $value): string
    {
        if ($value === null || $value === '') {
            return 'None';
        }

        if ($field === 'is_active') {
            return $value ? 'Enabled' : 'Disabled';
        }

        if ($field === 'registration_locked') {
            return $value ? 'Locked' : 'Unlocked';
        }

        if ($field === 'is_primary') {
            return $value ? 'Primary' : 'Secondary';
        }

        if ($field === 'status') {
            return match ((string) $value) {
                'pending_verification' => 'Pending Verification',
                'pending_approval' => 'Pending Approval',
                'approved' => 'Approved',
                'rejected' => 'Rejected',
                default => ucwords(str_replace('_', ' ', (string) $value)),
            };
        }

        if (in_array($field, ['date_of_birth', 'email_verified_at', 'approved_at'], true) && is_string($value)) {
            try {
                return Carbon::parse($value)->format('M j, Y');
            } catch (\Throwable) {
                // Fall back to raw string
            }
        }

        return static::formatAuditValue($value);
    }

    private static function formatAuditValue(mixed $value): string
    {
        if ($value === null || $value === '') {
            return 'empty';
        }

        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        if (is_array($value)) {
            return (string) json_encode($value, JSON_UNESCAPED_SLASHES);
        }

        $text = (string) $value;

        return mb_strlen($text) > 40 ? mb_substr($text, 0, 37).'...' : $text;
    }

    /**
     * @return array<string, string>
     */
    private static function stringifyMap(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        $result = [];
        foreach ($values as $key => $value) {
            $result[(string) $key] = is_scalar($value) || $value === null
                ? (string) ($value ?? 'null')
                : json_encode($value, JSON_UNESCAPED_SLASHES);
        }

        return $result;
    }
}

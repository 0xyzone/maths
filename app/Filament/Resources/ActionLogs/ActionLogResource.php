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
                            ->formatStateUsing(fn (?string $state, Activity $record): string => static::formatChangeSummary($record))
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
        return ucwords(str_replace('_', ' ', $field));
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

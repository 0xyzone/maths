<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\EventLiveStream;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LiveStreamsRelationManager extends RelationManager
{
    protected static string $relationship = 'liveStreams';

    protected static ?string $title = 'Live Streams';

    protected static ?string $modelLabel = 'Live Stream';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Stream Title')
                    ->placeholder('e.g. Main Stage Keynote or Geometry Hall')
                    ->required()
                    ->maxLength(255),
                Select::make('platform')
                    ->options([
                        EventLiveStream::PLATFORM_YOUTUBE => 'YouTube Live',
                        EventLiveStream::PLATFORM_VIMEO => 'Vimeo',
                        EventLiveStream::PLATFORM_TWITCH => 'Twitch',
                        EventLiveStream::PLATFORM_HLS => 'HLS Stream (.m3u8)',
                        EventLiveStream::PLATFORM_IFRAME => 'Custom Embed URL',
                    ])
                    ->default(EventLiveStream::PLATFORM_YOUTUBE)
                    ->native(false)
                    ->required(),
                TextInput::make('stream_url')
                    ->label('Stream / Video URL')
                    ->placeholder('https://www.youtube.com/watch?v=... or https://.../stream.m3u8')
                    ->url()
                    ->required()
                    ->maxLength(1000)
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Display Order')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
                Toggle::make('is_live')
                    ->label('Live / Visible on Event Page')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('platform')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => strtoupper((string) $state)),
                TextColumn::make('stream_url')
                    ->label('URL')
                    ->limit(45)
                    ->copyable(),
                IconColumn::make('is_live')
                    ->label('Live')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}

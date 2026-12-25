<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\EventMedia;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MediaRelationManager extends RelationManager
{
    protected static string $relationship = 'mediaItems';

    protected static ?string $title = 'Event Gallery';

    protected static ?string $modelLabel = 'Media Item';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Title (Optional)')
                    ->placeholder('e.g. Origami Fractal Booth')
                    ->maxLength(255),
                Select::make('media_type')
                    ->label('Media Type')
                    ->options([
                        EventMedia::TYPE_IMAGE => 'Photo / Image',
                        EventMedia::TYPE_VIDEO => 'Short Video (MP4 / WebM)',
                    ])
                    ->default(EventMedia::TYPE_IMAGE)
                    ->native(false)
                    ->required(),
                FileUpload::make('file_path')
                    ->label('Upload Photo or Video')
                    ->disk('public')
                    ->directory('event-gallery')
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'image/gif',
                        'video/mp4',
                        'video/webm',
                        'video/quicktime',
                    ])
                    ->maxSize(25600)
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('caption')
                    ->rows(2)
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Display Order')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
                Toggle::make('is_published')
                    ->label('Published to Event Page')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('file_path')
                    ->label('Preview')
                    ->disk('public')
                    ->square(),
                TextColumn::make('title')
                    ->placeholder('Untitled media')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('media_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ucfirst((string) $state)),
                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->since()
                    ->label('Uploaded'),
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

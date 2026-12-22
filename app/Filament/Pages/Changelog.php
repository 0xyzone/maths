<?php

namespace App\Filament\Pages;

use App\Services\ChangelogService;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class Changelog extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $navigationLabel = 'Version Timeline';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected static ?string $title = 'Version Timeline';

    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.changelog';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'releases' => ChangelogService::releases(),
            'latestVersion' => ChangelogService::latestVersion(),
            'isProd' => app()->environment('production'),
        ];
    }
}

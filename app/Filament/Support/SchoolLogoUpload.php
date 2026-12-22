<?php

namespace App\Filament\Support;

use App\Services\PngLogoOptimizer;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SchoolLogoUpload
{
    public static function make(string $name = 'logo'): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->acceptedFileTypes(['image/png'])
            ->imageEditor()
            ->imageAspectRatio('1:1')
            ->automaticallyOpenImageEditorForAspectRatio()
            ->disk('public')
            ->directory('school-logos')
            ->helperText('PNG only, 1:1 square ratio (auto-opens crop editor if not 1:1). Automatically optimized up to 1024x1024.')
            ->saveUploadedFileUsing(
                fn (TemporaryUploadedFile $file): string => PngLogoOptimizer::optimize($file, 'public', 'school-logos')
            );
    }
}

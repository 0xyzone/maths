<?php

namespace App\Console\Commands;

use App\Services\ChangelogService;
use Illuminate\Console\Command;

class VersionBumpCommand extends Command
{
    protected $signature = 'version:bump
        {type : Bump type: major, minor, or patch}
        {--summary= : Release summary bullet to record in changelog.md}
        {--section= : Changelog section heading (Added, Changed, Fixed)}';

    protected $description = 'Bump the SemVer version in changelog.md (major, minor, or patch).';

    public function handle(): int
    {
        $type = strtolower(trim((string) $this->argument('type')));
        if (! in_array($type, ['major', 'minor', 'patch'], true)) {
            $this->error('Invalid bump type. Use "major", "minor", or "patch".');

            return self::FAILURE;
        }

        $nextVersion = ChangelogService::nextVersion($type);
        $date = now()->format('Y-m-d');
        $section = (string) ($this->option('section') ?: match ($type) {
            'major' => 'Changed',
            'minor' => 'Added',
            'patch' => 'Fixed',
        });
        $summary = (string) ($this->option('summary') ?: "Release {$nextVersion} ({$type} update).");

        $path = base_path('changelog.md');
        $content = file_exists($path) ? (string) file_get_contents($path) : "# Changelog\n\n";

        $newEntry = "## [{$nextVersion}] - {$date}\n\n### {$section}\n- {$summary}\n\n";

        if (preg_match('/^##\s+\[/m', $content, $match, PREG_OFFSET_CAPTURE)) {
            $pos = $match[0][1];
            $updated = substr($content, 0, $pos).$newEntry.substr($content, $pos);
        } else {
            $updated = rtrim($content)."\n\n".$newEntry;
        }

        file_put_contents($path, $updated);

        $this->info("Bumped version ({$type}) -> {$nextVersion}");

        return self::SUCCESS;
    }
}

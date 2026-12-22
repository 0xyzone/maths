<?php

namespace App\Services;

class ChangelogService
{
    /**
     * Get the latest version string from changelog.md (e.g. "v0.1.0").
     */
    public static function latestVersion(): string
    {
        $releases = static::releases();

        return $releases[0]['version'] ?? 'v0.1.0';
    }

    /**
     * Parse changelog.md into a structured list of releases for the version timeline.
     *
     * @return array<int, array{version: string, date: ?string, sections: array<string, array<int, string>>}>
     */
    public static function releases(): array
    {
        $path = base_path('changelog.md');

        if (! file_exists($path)) {
            return [];
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES) ?: [];
        $releases = [];
        $currentRelease = null;
        $currentSection = 'Updates';

        foreach ($lines as $line) {
            $trimmed = trim($line);

            if (preg_match('/^##\s+\[([^\]]+)\](?:\s*-\s*(.+))?$/', $trimmed, $matches)) {
                if ($currentRelease !== null) {
                    $releases[] = $currentRelease;
                }

                $version = trim($matches[1]);
                if (! str_starts_with(strtolower($version), 'v') && strtolower($version) !== 'unreleased') {
                    $version = 'v'.$version;
                }

                $currentRelease = [
                    'version' => $version,
                    'date' => isset($matches[2]) ? trim($matches[2]) : null,
                    'sections' => [],
                ];
                $currentSection = 'Updates';

                continue;
            }

            if ($currentRelease === null) {
                continue;
            }

            if (preg_match('/^###\s+(.+)$/', $trimmed, $matches)) {
                $currentSection = trim($matches[1]);
                $currentRelease['sections'][$currentSection] ??= [];

                continue;
            }

            if (preg_match('/^[-*]\s+(.+)$/', $trimmed, $matches)) {
                $currentRelease['sections'][$currentSection][] = trim($matches[1]);
            }
        }

        if ($currentRelease !== null) {
            $releases[] = $currentRelease;
        }

        return $releases;
    }
}

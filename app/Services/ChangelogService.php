<?php

namespace App\Services;

class ChangelogService
{
    /**
     * Get the latest version string from changelog.md (e.g. "v0.7.0").
     */
    public static function latestVersion(): string
    {
        $releases = static::releases();

        return $releases[0]['version'] ?? 'v0.1.0';
    }

    /**
     * Compute the next SemVer string given a bump type ("major", "minor", or "patch").
     */
    public static function nextVersion(string $type): string
    {
        $latest = static::latestVersion();
        [$major, $minor, $patch] = static::parseSemver($latest);

        return match (strtolower(trim($type))) {
            'major' => 'v'.($major + 1).'.0.0',
            'minor' => 'v'.$major.'.'.($minor + 1).'.0',
            'patch' => 'v'.$major.'.'.$minor.'.'.($patch + 1),
            default => throw new \InvalidArgumentException("Invalid bump type '{$type}'. Expected major, minor, or patch."),
        };
    }

    /**
     * Parse changelog.md into a structured list of releases for the version timeline.
     *
     * @return array<int, array{
     *     version: string,
     *     date: ?string,
     *     type: string,
     *     type_label: string,
     *     sections: array<string, array<int, string>>
     * }>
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

            if (preg_match('/^##\s+\[([^\]]+)\](?:\s*-\s*([^\[]+?))?(?:\s*\[(MAJOR|MINOR|PATCH)\])?$/i', $trimmed, $matches)) {
                if ($currentRelease !== null) {
                    $releases[] = $currentRelease;
                }

                $version = trim($matches[1]);
                if (! str_starts_with(strtolower($version), 'v') && strtolower($version) !== 'unreleased') {
                    $version = 'v'.$version;
                }

                $explicitType = isset($matches[3]) ? strtolower(trim($matches[3])) : null;
                $semver = static::parseSemver($version);

                $currentRelease = [
                    'version' => $version,
                    'date' => isset($matches[2]) && trim($matches[2]) !== '' ? trim($matches[2]) : null,
                    'explicit_type' => $explicitType,
                    'semver' => $semver,
                    'type' => $explicitType ?? 'patch',
                    'type_label' => ucfirst($explicitType ?? 'patch'),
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

        // Infer release type by comparing each release against the previous (older) release
        $count = count($releases);
        for ($i = 0; $i < $count; $i++) {
            $explicit = $releases[$i]['explicit_type'];
            if ($explicit !== null) {
                $type = $explicit;
            } elseif ($i + 1 < $count) {
                [$maj, $min] = $releases[$i]['semver'];
                [$prevMaj, $prevMin] = $releases[$i + 1]['semver'];

                if ($maj > $prevMaj) {
                    $type = 'major';
                } elseif ($min > $prevMin) {
                    $type = 'minor';
                } else {
                    $type = 'patch';
                }
            } else {
                [$maj, $min, $pat] = $releases[$i]['semver'];
                if ($maj > 0 && $min === 0 && $pat === 0) {
                    $type = 'major';
                } elseif ($min > 0 && $pat === 0) {
                    $type = 'minor';
                } else {
                    $type = 'patch';
                }
            }

            $releases[$i]['type'] = $type;
            $releases[$i]['type_label'] = match ($type) {
                'major' => 'Major',
                'minor' => 'Minor',
                default => 'Patch',
            };

            unset($releases[$i]['explicit_type'], $releases[$i]['semver']);
        }

        return $releases;
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    public static function parseSemver(string $version): array
    {
        $clean = ltrim(trim($version), 'vV');
        if (preg_match('/^(\d+)\.(\d+)\.(\d+)/', $clean, $m)) {
            return [(int) $m[1], (int) $m[2], (int) $m[3]];
        }

        return [0, 1, 0];
    }
}

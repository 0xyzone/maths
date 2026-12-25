<?php

namespace Tests\Feature;

use App\Services\ChangelogService;
use Tests\TestCase;

class BrandingAndChangelogTest extends TestCase
{
    public function test_changelog_service_parses_latest_version_and_releases(): void
    {
        $latest = ChangelogService::latestVersion();
        $releases = ChangelogService::releases();

        $this->assertNotEmpty($releases);
        $this->assertSame($releases[0]['version'], $latest);
        $this->assertContains($releases[0]['type'], ['major', 'minor', 'patch']);
    }

    public function test_changelog_service_calculates_major_minor_and_patch_bumps(): void
    {
        $latest = ChangelogService::latestVersion();
        [$maj, $min, $pat] = ChangelogService::parseSemver($latest);

        $this->assertSame('v'.($maj + 1).'.0.0', ChangelogService::nextVersion('major'));
        $this->assertSame("v{$maj}.".($min + 1).'.0', ChangelogService::nextVersion('minor'));
        $this->assertSame("v{$maj}.{$min}.".($pat + 1), ChangelogService::nextVersion('patch'));
    }

    public function test_home_page_renders_brand_logo_version_pill_and_local_favicon(): void
    {
        $latest = ChangelogService::latestVersion();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('favicon-local.svg', false);
        $response->assertSee($latest);
        $response->assertSee('open-version-timeline', false);
    }

    public function test_changelog_page_renders_timeline(): void
    {
        $latest = ChangelogService::latestVersion();

        $response = $this->get('/changelog');

        $response->assertStatus(200);
        $response->assertSee('Version Timeline');
        $response->assertSee($latest);
    }

    public function test_filament_portal_login_renders_brand_logo_and_version_pill(): void
    {
        $latest = ChangelogService::latestVersion();

        $this->get('/portal/login')->assertRedirect(route('login'));

        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('favicon-local.svg', false);
        $response->assertSee($latest);
        $response->assertSee('version-timeline-dialog', false);
    }
}

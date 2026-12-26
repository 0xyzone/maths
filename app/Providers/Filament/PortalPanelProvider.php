<?php

namespace App\Providers\Filament;

use Agroezinger\FilamentShieldEnhanced\FilamentShieldEnhancedPlugin;
use App\Filament\Auth\RedirectToUnifiedLogin;
use App\Http\Middleware\RedirectWrongPanelUser;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PortalPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $isProduction = app()->environment('production');

        return $panel
            ->default()
            ->id('portal')
            ->path('portal')
            ->login(RedirectToUnifiedLogin::class)
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->databaseNotifications()
            ->databaseNotificationsPollingInterval(null)
            ->colors([
                'primary' => $isProduction ? Color::Cyan : Color::Slate,
            ])
            ->navigationGroups([
                'Exhibitions',
                'Administration',
                'System',
            ])
            ->favicon(asset($isProduction ? 'favicon-prod.svg' : 'favicon-local.svg'))
            ->brandLogo(fn () => view('components.brand-logo', ['inFilament' => true]))
            ->brandLogoHeight('2.25rem')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('components.vite-hot-reload'),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('components.portal-glass-theme'),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('components.panel-forms-theme'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn () => view('components.panel-ambient-logo'),
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('components.reverb-status-indicator'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('components.version-timeline-modal'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('components.deploy-maintenance-wall'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('components.panel-motion'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('components.password-strength-meter'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('components.custom-datetime-picker'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('components.image-lightbox'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => auth('web')->check()
                    ? view('components.live-panel-notifications', ['channel' => 'portal.notifications'])
                    : '',
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([])
            ->plugins([
                FilamentShieldPlugin::make(),
                FilamentShieldEnhancedPlugin::make(),
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                RedirectWrongPanelUser::class,
                Authenticate::class,
            ]);
    }
}

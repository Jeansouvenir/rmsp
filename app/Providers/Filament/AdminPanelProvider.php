<?php

namespace App\Providers\Filament;

use App\Http\Middleware\CheckAccountStatus;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\MultiFactor\Email\EmailAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            //->registration()
            ->profile()
            ->passwordReset()
            //->emailVerification()
            //->emailChangeVerification()
            // ->navigationItems([
            //     NavigationItem::make('Blog')
            //     ->url('https://havath.com', shouldOpenInNewTab:true)
            //     ->icon('heroicon-o-pencil-square')
            // ])
            // ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->sidebarCollapsibleOnDesktop()
            ->spa()
            ->brandLogo(asset('images/logo.svg'))
            ->favicon(asset('images/logo.svg'))
            ->unsavedChangesAlerts()
            ->databaseNotifications()
            ->colors([
                'primary' => Color::Amber,
            ])
            //->viteTheme('resources/css/filament/admin/theme.css')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                //AccountWidget::class,
                //FilamentInfoWidget::class,
            ])
            // Enable these codes for Multi Authentication & 2FA
            // ->multiFactorAuthentication([
            //     AppAuthentication::make()
            //         ->recoverable()
            //         ->recoveryCodeCount(10)
            //         ->codeWindow(4),
            //     EmailAuthentication::make()
            //         ->codeExpiryMinutes(4),
            // ], isRequired: true)
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                // class to check if the user account is active or not.
                CheckAccountStatus::class,
            ])
            ->authMiddleware([
                Authenticate::class,
        ])
        ->plugins([
            FilamentShieldPlugin::make()
        ]);
    }
}

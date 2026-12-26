<?php

namespace App\Providers\Filament;

use App\Filament\Pages\CampusDashboard;
use App\Filament\Pages\StaffLogin;
use App\Filament\Widgets\CampusOverview;
use App\Filament\Widgets\UpcomingEvents;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\View\View;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Campus Events')
            ->brandLogo(fn (): View => view('filament.campus.brand'))
            ->brandLogoHeight('2.25rem')
            ->login(StaffLogin::class)
            ->colors(['primary' => [
                50 => '#fff5f8',
                100 => '#fbe6ee',
                200 => '#f4c9da',
                300 => '#e8a8c3',
                400 => '#cc789d',
                500 => '#8b3e5b',
                600 => '#77334d',
                700 => '#652b43',
                800 => '#512338',
                900 => '#3d1a2a',
                950 => '#2a121e',
            ]])
            ->sidebarWidth('15rem')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->pages([CampusDashboard::class])
            ->widgets([CampusOverview::class, UpcomingEvents::class])
            ->renderHook(PanelsRenderHook::HEAD_END, fn (): View => view('filament.campus.styles'))
            ->renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, fn (): View => view('filament.campus.login-visual'), [StaffLogin::class])
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, fn (): View => view('filament.campus.login-help'), [StaffLogin::class])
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
            ])
            ->authMiddleware([Authenticate::class]);
    }
}

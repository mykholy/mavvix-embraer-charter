<?php
namespace App\Providers\Filament;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Pages\Dashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
class AdminPanelProvider extends PanelProvider {
 public function panel(Panel $panel): Panel {
  return $panel->default()->id('admin')->path('admin')->login()
    ->databaseNotifications()->brandName('Embraer Charter • Operations')->colors(['primary'=>Color::hex('#102D4B')])
    ->discoverResources(in: app_path('Filament/Resources'),for:'App\\Filament\\Resources')
    ->pages([Dashboard::class])->discoverWidgets(in:app_path('Filament/Widgets'),for:'App\\Filament\\Widgets')
    ->middleware([EncryptCookies::class,AddQueuedCookiesToResponse::class,StartSession::class,AuthenticateSession::class,ShareErrorsFromSession::class,VerifyCsrfToken::class,SubstituteBindings::class,DisableBladeIconComponents::class,DispatchServingFilamentEvent::class])
    ->authMiddleware([Authenticate::class]);
 }
}

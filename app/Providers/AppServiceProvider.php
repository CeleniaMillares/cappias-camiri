<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\Usuario;
use App\Models\Categoria;
use App\Models\Socio;      
use App\Models\CuotaSocio; 
use App\Observers\AuditoriaObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        date_default_timezone_set(config('app.timezone'));
        \Illuminate\Support\Facades\App::setLocale(config('app.locale'));
        Carbon::setLocale('es');

        Producto::observe(AuditoriaObserver::class);
        Venta::observe(AuditoriaObserver::class);
        Usuario::observe(AuditoriaObserver::class);
        Categoria::observe(AuditoriaObserver::class);
        Socio::observe(AuditoriaObserver::class);
        CuotaSocio::observe(AuditoriaObserver::class);

        $composer = function ($view): void {
            $user = auth()->user();
            if ($user) {
                $user->loadMissing('roles');
            }

            $esAdmin = $user?->hasRole('Administrador') ?? false;
        $notificacionesNoLeidas = ($user && ! $esAdmin) ? $user->unreadNotifications()->latest()->take(10)->get() : collect();
        $notificacionesNoLeidasCount = ($user && ! $esAdmin) ? $user->unreadNotifications()->count() : 0;
            $view->with([
                'canAdmin' => $esAdmin,
                'canDirectiva' => $user?->hasRole('Directiva') ?? false,
                'canSocioInstructor' => $user?->hasRole('Socio/Instructor') ?? false,
                'notificacionesNoLeidas' => $notificacionesNoLeidas,
                'notificacionesNoLeidasCount' => $notificacionesNoLeidasCount,
            ]);
        };
        View::composer(['Layouts.app', 'layouts.app'], $composer);
    }
}
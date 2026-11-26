<?php

namespace App\Console\Commands;

use App\Models\CuotaSocio;
use App\Models\Socio;
use App\Notifications\MensualidadPendiente;
use App\Support\RoleNotifier;
use Carbon\Carbon;
use Illuminate\Console\Command;

class NotificarMensualidadesPendientes extends Command
{
    protected $signature = 'socios:notificar-mensualidades';
    protected $description = 'Notifica a socios con mensualidades pendientes del mes actual';

    public function handle(): int
    {
        $mesActual = now()->format('Y-m');
        $inicioMes = now()->startOfMonth();
        $labelMes = ucfirst(now()->translatedFormat('F Y'));

        $socios = Socio::with('usuario')->where('estado', 'ACTIVO')->get();
        foreach ($socios as $socio) {
            $usuario = $socio->usuario;
            if (! $usuario || ! $usuario->activo) continue;

            $fechaInscripcion = Carbon::parse($socio->fecha_inscripcion)->startOfMonth();
            if ($fechaInscripcion->gt($inicioMes)) continue;

            $pagada = CuotaSocio::where('id_socio', $socio->id_socio)
                ->where('tipo', 'MENSUALIDAD')
                ->where('periodo', $mesActual)
                ->where('estado', 'CONFIRMADO')
                ->exists();
            if ($pagada) continue;

            RoleNotifier::notifyUserOnce($usuario, new MensualidadPendiente($labelMes), ['mes' => $labelMes]);
        }

        $this->info('Notificaciones de mensualidad pendiente procesadas.');
        return self::SUCCESS;
    }
}

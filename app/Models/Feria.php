<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTitleCase;

class Feria extends Model
{
    use HasUuids, HasTitleCase;

    protected $table = 'ferias';
    protected $primaryKey = 'id_feria';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nombre', 'descripcion', 'fecha', 'fecha_fin', 'fecha_limite_confirmacion', 'lugar', 'imagen_url', 'limite_socios'];

    protected function titleCaseAttributes(): array
    {
        return ['nombre'];
    }

    // Relación: Una feria tiene muchas ventas
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'id_feria', 'id_feria');
    }

    public function socios()
    {
        return $this->belongsToMany(
            Socio::class,
            'feria_socio',
            'id_feria',
            'id_socio',
            'id_feria',
            'id_socio'
        )->withPivot('estado')->withTimestamps();
    }

    public function getEstadoAttribute(): string
    {
        $hoy = Carbon::today();
        $fin = $this->fecha_fin ? Carbon::parse($this->fecha_fin) : null;
        $inicio = $this->fecha ? Carbon::parse($this->fecha) : null;

        if ($fin && $hoy->gt($fin)) {
            return 'TERMINADO';
        }
        if (!$fin && $inicio && $hoy->gt($inicio)) {
            return 'TERMINADO';
        }

        return 'ACTIVA';
    }
}
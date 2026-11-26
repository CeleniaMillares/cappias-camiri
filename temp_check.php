<?php
$p = App\Models\PagoSocio::orderBy('created_at','desc')->first();
$ctrl = new App\Http\Controllers\Web\PagoSocioController();
$ref = new ReflectionMethod($ctrl, 'descargarRecibo');
echo "ok";

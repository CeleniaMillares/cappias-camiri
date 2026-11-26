@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="/admin/alumnos" class="mb-4 inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600">
        <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Volver a Alumnos
    </a>

    <h1 class="text-2xl font-bold mb-2">Inscribir Alumno</h1>
    
    <!-- Tarjeta del Curso -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex gap-4 items-center">
        @if($horario->curso->imagen_url)
            <img src="{{ asset('storage/' . $horario->curso->imagen_url) }}" class="w-24 h-24 object-cover rounded-lg shadow-md border border-gray-200">
        @else
            <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400"><i class="fas fa-book fa-2x"></i></div>
        @endif
        <div>
            <h2 class="text-xl font-bold text-gray-800">{{ $horario->curso->nombre }}</h2>
            <p class="text-gray-600 mt-1"><i class="far fa-clock mr-1"></i> {{ $horario->dia_semana }} ({{ $horario->hora_inicio }} - {{ $horario->hora_fin }})</p>
            <p class="text-green-600 font-bold mt-1 text-lg">Costo: Bs. {{ number_format($horario->curso->costo, 2) }}</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 p-3 rounded-lg mb-4 shadow-sm">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/admin/inscripciones" enctype="multipart/form-data" autocomplete="off" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        @csrf
        <input type="hidden" name="id_horario_curso" id="id_horario_curso" value="{{ $horario->id_horario_curso }}" data-fecha-limite="{{ $horario->fecha_limite_inscripcion ?? '' }}">
        <input type="hidden" name="id_alumno" id="id_alumno" value="{{ old('id_alumno', $alumnoSeleccionado->id_alumno ?? '') }}">

        @if($idCurso !== '')
            <div class="mb-4">
                <label class="block mb-1 font-semibold text-gray-700">Curso:</label>
                <select class="w-full border-gray-300 border p-2 rounded-lg bg-gray-100" disabled>
                    <option value="{{ $idCurso }}" selected>{{ $horario->curso->nombre }}</option>
                </select>
                <input type="hidden" name="id_curso" value="{{ $idCurso }}">
            </div>
        @endif

        <h3 class="text-lg font-bold border-b pb-2 mb-4">Datos del Alumno</h3>
        @if($alumnoSeleccionado)
            <p class="mb-3 text-sm font-semibold text-blue-700">Alumno existente seleccionado. Sus datos no se pueden editar.</p>
        @endif
        <div id="msj_alumno" class="mb-3 text-sm font-semibold hidden"></div>
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="col-span-2">
                <label for="nombres_alumno" class="block mb-1 font-semibold text-gray-700">Nombre Completo:</label>
                <input type="text" id="nombres_alumno" name="nombres" value="{{ old('nombres', $alumnoSeleccionado->nombres ?? '') }}" autocomplete="off" autocorrect="off" autocapitalize="words" spellcheck="false" class="w-full border-gray-300 border p-2 rounded-lg focus:ring-blue-500 focus:border-blue-500 @if($alumnoSeleccionado) bg-gray-100 @endif" required @if($alumnoSeleccionado) readonly @endif>
            </div>
            <div>
                <label for="ci_alumno" class="block mb-1 font-semibold text-gray-700">CI:</label>
                <div class="flex gap-2">
                    <input type="text" id="ci_alumno" name="ci" value="{{ old('ci', $alumnoSeleccionado->ci ?? '') }}" autocomplete="off" inputmode="numeric" autocorrect="off" spellcheck="false" class="w-full border-gray-300 border p-2 rounded-lg focus:ring-blue-500 focus:border-blue-500 @if($alumnoSeleccionado) bg-gray-100 @endif" required minlength="6" maxlength="13" pattern="[0-9]{6,10}(-[A-Za-z0-9]{1,2})?" @if($alumnoSeleccionado) readonly @endif>
                    @unless($alumnoSeleccionado)
                        <button type="button" id="btn_buscar_ci" class="bg-blue-600 text-white px-3 py-2 rounded-lg font-semibold hover:bg-blue-700">Buscar</button>
                    @endunless
                </div>
            </div>
            <div>
                <label for="edad_alumno" class="block mb-1 font-semibold text-gray-700">Edad:</label>
                <input type="number" id="edad_alumno" name="edad" value="{{ old('edad', $alumnoSeleccionado->edad ?? '') }}" autocomplete="off" class="w-full border-gray-300 border p-2 rounded-lg focus:ring-blue-500 focus:border-blue-500 @if($alumnoSeleccionado) bg-gray-100 @endif" required @if($alumnoSeleccionado) readonly @endif>
            </div>
            <div class="col-span-2">
                <label for="telefono_alumno" class="block mb-1 font-semibold text-gray-700">TelÇ¸fono:</label>
                <input type="text" id="telefono_alumno" name="telefono" value="{{ old('telefono', $alumnoSeleccionado->telefono ?? '') }}" autocomplete="off" autocorrect="off" spellcheck="false" class="w-full border-gray-300 border p-2 rounded-lg focus:ring-blue-500 focus:border-blue-500 @if($alumnoSeleccionado) bg-gray-100 @endif" required inputmode="numeric" minlength="7" maxlength="8" pattern="[0-9]{7,8}" @if($alumnoSeleccionado) readonly @endif>
            </div>
        </div>

        <h3 class="text-lg font-bold border-b pb-2 mb-4 mt-6 text-gray-800">Método de Pago</h3>
        <div class="mb-4">
            <select name="metodo_pago" id="metodo_pago" class="w-full border-gray-300 border p-2 rounded-lg" onchange="actualizarPago()" required>
                <option value="EFECTIVO" @selected(old('metodo_pago')==='EFECTIVO')>Efectivo</option>
                <option value="QR" @selected(old('metodo_pago')==='QR')>Pago QR</option>
                <option value="MIXTO" @selected(old('metodo_pago')==='MIXTO')>Mixto (Efectivo + QR)</option>
            </select>
        </div>

        <div id="div_mixto" class="mb-6 hidden bg-yellow-50 p-4 rounded-lg border border-yellow-200">
            <label class="block mb-2 font-semibold text-yellow-800">¿Cuánto se pagó en Efectivo? (Bs):</label>
            <input type="number" step="0.01" min="0" name="monto_efectivo" id="monto_efectivo" value="{{ old('monto_efectivo', 0) }}" class="w-full border-yellow-300 p-3 rounded-lg border text-lg font-bold" oninput="calcularMixto('efectivo')">
            <p class="text-sm text-yellow-700 mt-2">Saldo por QR: <b id="saldo_qr_text">Bs. 0.00</b></p>
        </div>

        <div id="div_qr" class="mb-6 bg-blue-50 p-4 rounded-lg border border-blue-200 text-center hidden">
            <p class="font-bold text-blue-800 mb-2">Escanee el QR de CAPPIAS</p>
            @php $qrSrc = $qr_oficial ? asset('storage/' . $qr_oficial) : null; @endphp
            @if($qrSrc)
                <img id="qr_image" src="{{ $qrSrc }}" class="mx-auto w-48 h-48 object-contain border p-2 bg-white rounded shadow-sm" alt="QR CAPPIAS">
            @else
                <div id="qr_placeholder" class="mx-auto w-40 h-40 bg-yellow-50 border-2 border-dashed border-yellow-300 rounded flex flex-col items-center justify-center text-yellow-700 p-3">
                    <i class="fas fa-qrcode text-3xl mb-2"></i>
                    <p class="text-[10px] font-semibold text-center">QR no configurado</p>
                    <p class="text-[9px] text-center mt-1">Contacte al Administrador</p>
                    <img id="qr_image" class="hidden mx-auto w-full h-full object-contain" alt="QR temporal">
                </div>
            @endif
            <div class="mt-4 pt-3 border-t border-blue-200">
                <p class="text-xs text-red-600 font-semibold mb-2"><i class="fas fa-exclamation-triangle"></i> ¿El QR no funciona?</p>
                <label for="qr_alternativo" class="cursor-pointer inline-block bg-white text-blue-600 border border-blue-300 px-3 py-1.5 rounded-lg hover:bg-blue-50 transition text-xs font-semibold shadow-sm">
                    <i class="fas fa-upload mr-1"></i> Subir QR temporal
                </label>
                <input type="file" id="qr_alternativo" name="qr_alternativo" accept="image/*" class="hidden" onchange="cambiarQR(event)">
            </div>
            <label class="flex items-center justify-center gap-2 mt-4 cursor-pointer">
                <input type="checkbox" name="confirmar_qr" value="1" class="w-5 h-5 text-blue-600 rounded" @checked(old('confirmar_qr'))>
                <span class="font-bold text-blue-800 text-sm">Confirmo que el pago ya fue recibido</span>
            </label>
        </div>

        <div class="bg-gray-50 p-4 rounded-lg mb-6 flex justify-between items-center border border-gray-200">
            <span class="text-lg font-bold text-gray-700">TOTAL A PAGAR:</span>
            <span id="total-venta" class="text-2xl font-extrabold text-green-600">Bs. {{ number_format($costo ?? $horario->curso->costo, 2) }}</span>
        </div>

        @if(Auth::user()->hasRole('Directiva'))
        @if(($horario->curso->estado ?? '') === 'CERRADO')
        <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-lg">
            <label class="flex items-start gap-2 text-sm font-semibold text-amber-800 cursor-pointer">
                <input type="checkbox" name="forzar_inscripcion_curso_cerrado" value="1" class="mt-1 rounded" {{ old('forzar_inscripcion_curso_cerrado') ? 'checked' : '' }}>
                <span>Registrar inscripción por excepción en curso terminado/cerrado (alumno olvidado).</span>
            </label>
        </div>
        @endif
        <div id="contenedor_forzar" class="hidden mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
            <label class="flex items-center gap-2 text-sm font-semibold text-red-700">
                <input type="checkbox" id="forzar_inscripcion" name="forzar_inscripcion" value="1" class="rounded" @checked(old('forzar_inscripcion'))>
                Forzar inscripción fuera de fecha (Solo Directiva)
            </label>
            <p class="text-xs text-red-600 mt-1">La fecha límite de inscripción para este grupo ya venció.</p>
        </div>
        @endif
        <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 w-full font-bold shadow-sm">
            <i class="fas fa-save mr-2"></i> Registrar Inscripción
        </button>
    </form>
</div>

<script>
    const costoCurso = {{ (float) ($costo ?? $horario->curso->costo) }};

    function obtenerCosto() { return costoCurso; }

    function actualizarVisibilidadForzar() {
        const contenedor = document.getElementById('contenedor_forzar');
        const checkbox = document.getElementById('forzar_inscripcion');
        if (!contenedor) return;
        const horario = document.getElementById('id_horario_curso');
        const fechaLimite = horario?.dataset.fechaLimite || '';
        const hoy = new Date();
        hoy.setHours(0, 0, 0, 0);
        const vencida = !!fechaLimite && new Date(fechaLimite + 'T00:00:00') < hoy;
        contenedor.classList.toggle('hidden', !vencida);
        if (!vencida && checkbox) checkbox.checked = false;
    }

    function actualizarTotal() {
        const costo = obtenerCosto();
        const total = document.getElementById('total_pagar');
        if (total) total.value = costo.toFixed(2);
        const totalVenta = document.getElementById('total-venta');
        if (totalVenta) totalVenta.textContent = 'Bs. ' + costo.toFixed(2);
        const txt = document.getElementById('costo_curso_text');
        if (txt) txt.textContent = costo.toFixed(2);
        calcularMixto('efectivo');
        actualizarVisibilidadForzar();
    }

    function calcularMixto(origen) {
        const total = obtenerCosto();
        const ef = document.getElementById('monto_efectivo');
        let efectivo = parseFloat(ef?.value) || 0;
        if (efectivo > total) { efectivo = total; if (ef) ef.value = total.toFixed(2); }
        if (efectivo < 0) { efectivo = 0; if (ef) ef.value = '0.00'; }
        const saldo = Math.max(0, total - efectivo);
        const saldoText = document.getElementById('saldo_qr_text') || document.getElementById('saldo_text');
        if (saldoText) saldoText.textContent = 'Bs. ' + saldo.toFixed(2);
    }

    function calcularSaldo() { calcularMixto('efectivo'); }

    function actualizarPago() {
        const metodo = document.getElementById('metodo_pago').value;
        document.getElementById('div_mixto').classList.toggle('hidden', metodo !== 'MIXTO');
        document.getElementById('div_qr').classList.toggle('hidden', metodo === 'EFECTIVO');
        if (metodo === 'MIXTO') calcularMixto('efectivo');
    }

    function cambiarQR(event) {
        const file = event.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const image = document.getElementById('qr_image');
            image.src = e.target.result;
            image.classList.remove('hidden');
            document.getElementById('qr_placeholder')?.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    const msjAlumno = document.getElementById('msj_alumno');

    function mostrarMensajeAlumno(texto, color) {
        if (!msjAlumno) return;
        msjAlumno.textContent = texto;
        msjAlumno.className = 'mb-3 text-sm font-semibold ' + color;
    }

    function limpiarMensajeAlumno() {
        if (!msjAlumno) return;
        msjAlumno.textContent = '';
        msjAlumno.className = 'mb-3 text-sm font-semibold hidden';
    }

        async function buscarAlumnoPorCi(e) {
        if (e) e.preventDefault();
        ['nombres_alumno','ci_alumno','edad_alumno','telefono_alumno'].forEach(function(id){ var el=document.getElementById(id); if(el) el.removeAttribute('readonly'); });

        const input = document.getElementById('ci_alumno');
        const btn = document.getElementById('btn_buscar_ci');
        const idAlumnoInput = document.getElementById('id_alumno');
        const horario = document.getElementById('id_horario_curso');
        const ci = input?.value.trim() ?? '';
        if (ci.length < 6) { mostrarMensajeAlumno('Ingrese un CI válido para buscar.', 'text-amber-700'); return; }

        if (btn) { btn.disabled = true; btn.textContent = 'Buscando...'; }
        try {
            const params = new URLSearchParams();
            if (horario?.value) params.set('id_horario_curso', horario.value);
            const url = `/admin/buscar-alumno/${encodeURIComponent(ci)}${params.toString() ? '?' + params.toString() : ''}`;
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (response.status === 404) {
                if (idAlumnoInput) idAlumnoInput.value = '';
                mostrarMensajeAlumno('CI no encontrado. Puedes registrar un alumno nuevo.', 'text-blue-700');
                return;
            }
            if (!response.ok) return;
            const data = await response.json();
            if (!data.encontrado) {
                if (idAlumnoInput) idAlumnoInput.value = '';
                mostrarMensajeAlumno('CI no encontrado. Puedes registrar un alumno nuevo.', 'text-blue-700');
                return;
            }

            if (idAlumnoInput) idAlumnoInput.value = data.id_alumno ?? '';
            document.getElementById('nombres_alumno').value = data.nombres ?? '';
            document.getElementById('telefono_alumno').value = data.telefono ?? '';
            document.getElementById('edad_alumno').value = data.edad ?? '';
            if (data.ya_inscrito_en_grupo) {
                mostrarMensajeAlumno('Este alumno ya está inscrito en este curso/grupo.', 'text-red-700');
            } else {
                mostrarMensajeAlumno('Alumno existente encontrado. Se inscribirá al nuevo curso.', 'text-green-700');
            }
        } catch (error) {
            console.error(error);
            mostrarMensajeAlumno('No se pudo buscar el CI. Intenta nuevamente.', 'text-red-700');
        } finally {
            if (btn) { btn.disabled = false; btn.textContent = 'Buscar'; }
        }
    }

    const inputCiAlumno = document.getElementById('ci_alumno');
    inputCiAlumno?.addEventListener('input', function () {
        const idAlumnoInput = document.getElementById('id_alumno');
        if (idAlumnoInput) idAlumnoInput.value = '';
        limpiarMensajeAlumno();
    });
    document.getElementById('btn_buscar_ci')?.addEventListener('click', buscarAlumnoPorCi);

    // Evita autocompletado agresivo del navegador que reemplaza campos ya escritos.
    ['nombres_alumno', 'ci_alumno', 'edad_alumno', 'telefono_alumno'].forEach(function (id) {
        const el = document.getElementById(id);
        if (!el || el.readOnly) return;
        el.setAttribute('readonly', 'readonly');
        const unlock = function () { el.removeAttribute('readonly'); };
        el.addEventListener('focus', unlock, { once: true });
        el.addEventListener('pointerdown', unlock, { once: true });
    });

    document.addEventListener('DOMContentLoaded', function () { actualizarTotal(); actualizarPago(); actualizarVisibilidadForzar(); });
</script>
@endsection
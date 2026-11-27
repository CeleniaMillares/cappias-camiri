

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <a href="/admin/alumnos" class="inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600"><i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Volver a Alumnos</a>

    <h1 class="text-2xl font-bold text-gray-800 mt-2 mb-6">Inscribir Alumno</h1>

    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 p-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if($cursos->isEmpty()): ?>
        <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 p-4 rounded-lg">No hay cursos activos con los que puedas inscribir alumnos.</div>
    <?php else: ?>
        <form method="POST" action="/admin/alumnos/inscribir" enctype="multipart/form-data" autocomplete="off" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id_alumno" id="id_alumno" value="<?php echo e(old('id_alumno', $alumnoSeleccionado->id_alumno ?? '')); ?>">
            <div class="mb-6 grid gap-4 md:grid-cols-2">
                <div>
                    <label for="id_curso" class="mb-1 block font-semibold">Curso</label>
                    <select id="id_curso" name="id_curso" class="w-full rounded-lg border p-2" <?php if($idCursoSeleccionado !== ''): echo 'disabled'; endif; ?> required>
                        <option value="">Seleccione un curso</option>
                        <?php $__currentLoopData = $cursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($curso->id_curso); ?>" <?php if($idCursoSeleccionado === $curso->id_curso): echo 'selected'; endif; ?>><?php echo e($curso->nombre); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php if($idCursoSeleccionado !== ''): ?>
                        <input type="hidden" name="id_curso" value="<?php echo e($idCursoSeleccionado); ?>">
                    <?php endif; ?>
                </div>
                <div>
                    <label for="id_horario_curso" class="mb-1 block font-semibold">Grupo / Horario</label>
                    <select id="id_horario_curso" name="id_horario_curso" class="w-full rounded-lg border p-2" onchange="actualizarTotal()" required>
                        <option value="">Seleccione un grupo</option>
                    <?php $__currentLoopData = $cursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = $curso->horarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $horario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($horario->id_horario_curso); ?>" data-curso-id="<?php echo e($curso->id_curso); ?>" data-costo="<?php echo e($curso->costo); ?>" data-fecha-limite="<?php echo e($horario->fecha_limite_inscripcion ?? ''); ?>" <?php if(old('id_horario_curso') === $horario->id_horario_curso): echo 'selected'; endif; ?>>
                                Grupo <?php echo e($index + 1); ?> - <?php echo e($horario->dia_semana); ?>, <?php echo e(\Carbon\Carbon::parse($horario->hora_inicio)->format('H:i')); ?>-<?php echo e(\Carbon\Carbon::parse($horario->hora_fin)->format('H:i')); ?> (Bs. <?php echo e(number_format($curso->costo, 2)); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <h2 class="font-bold text-lg border-b pb-2 mb-4">Datos del Alumno</h2>
            <?php if($alumnoSeleccionado): ?>
                <p class="mb-3 text-sm font-semibold text-blue-700">Alumno existente seleccionado. Solo debe elegir el curso y el grupo.</p>
            <?php endif; ?>
            <div id="msj_alumno" class="mb-3 text-sm font-semibold hidden"></div>
            <div class="grid md:grid-cols-2 gap-4 mb-6">
                <div class="md:col-span-2">
                    <label for="nombres_alumno" class="block mb-1 font-semibold">Nombre completo</label>
                    <input id="nombres_alumno" name="nombres" value="<?php echo e(old('nombres', $alumnoSeleccionado->nombres ?? '')); ?>" class="w-full border p-2 rounded-lg <?php if($alumnoSeleccionado): ?> bg-gray-100 <?php endif; ?>" required maxlength="150" <?php if($alumnoSeleccionado): ?> readonly <?php endif; ?>>
                </div>
                <div>
                    <label for="ci_alumno" class="block mb-1 font-semibold">CI</label>
                    <div class="flex gap-2">
                        <input id="ci_alumno" name="ci" value="<?php echo e(old('ci', $alumnoSeleccionado->ci ?? '')); ?>" autocomplete="off" inputmode="numeric" autocorrect="off" spellcheck="false" class="w-full border p-2 rounded-lg <?php if($alumnoSeleccionado): ?> bg-gray-100 <?php endif; ?>" required minlength="6" maxlength="13" pattern="[0-9]{6,10}(-[A-Za-z0-9]{1,2})?" <?php if($alumnoSeleccionado): ?> readonly <?php endif; ?>>
                        <?php if (! ($alumnoSeleccionado)): ?>
                            <button type="button" id="btn_buscar_ci" class="bg-blue-600 text-white px-3 py-2 rounded-lg font-semibold hover:bg-blue-700">Buscar</button>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <label for="edad_alumno" class="block mb-1 font-semibold">Edad</label>
                    <input type="number" id="edad_alumno" name="edad" value="<?php echo e(old('edad', $alumnoSeleccionado->edad ?? '')); ?>" min="1" class="w-full border p-2 rounded-lg <?php if($alumnoSeleccionado): ?> bg-gray-100 <?php endif; ?>" required <?php if($alumnoSeleccionado): ?> readonly <?php endif; ?>>
                </div>
                <div class="md:col-span-2">
                    <label for="telefono_alumno" class="block mb-1 font-semibold">Teléfono</label>
                    <input id="telefono_alumno" name="telefono" value="<?php echo e(old('telefono', $alumnoSeleccionado->telefono ?? '')); ?>" autocomplete="off" autocorrect="off" spellcheck="false" class="w-full border p-2 rounded-lg <?php if($alumnoSeleccionado): ?> bg-gray-100 <?php endif; ?>" required inputmode="numeric" minlength="7" maxlength="8" pattern="[0-9]{7,8}" <?php if($alumnoSeleccionado): ?> readonly <?php endif; ?>>
                </div>
            </div>

            <h2 class="font-bold text-lg border-b pb-2 mb-4 mt-6 text-gray-800">Método de Pago</h2>
            <div class="mb-4">
                <select name="metodo_pago" id="metodo_pago" class="w-full border-gray-300 border p-2 rounded-lg" onchange="actualizarPago()" required>
                    <option value="EFECTIVO" <?php if(old('metodo_pago') === 'EFECTIVO'): echo 'selected'; endif; ?>>Efectivo</option>
                    <option value="QR" <?php if(old('metodo_pago') === 'QR'): echo 'selected'; endif; ?>>Pago QR</option>
                    <option value="MIXTO" <?php if(old('metodo_pago') === 'MIXTO'): echo 'selected'; endif; ?>>Mixto (Efectivo + QR)</option>
                </select>
            </div>

            <div id="div_mixto" class="mb-6 hidden bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                <label class="block mb-2 font-semibold text-yellow-800">¿Cuánto se pagó en Efectivo? (Bs):</label>
                <input type="number" step="0.01" min="0" name="monto_efectivo" id="monto_efectivo" value="<?php echo e(old('monto_efectivo', 0)); ?>" class="w-full border-yellow-300 p-3 rounded-lg border text-lg font-bold" oninput="calcularMixto('efectivo')">
                <p class="text-sm text-yellow-700 mt-2">Saldo por QR: <b id="saldo_qr_text">Bs. 0.00</b></p>
            </div>

            <div id="div_qr" class="mb-6 bg-blue-50 p-4 rounded-lg border border-blue-200 text-center hidden">
                <p class="font-bold text-blue-800 mb-2">Escanee el QR de CAPPIAS</p>
                <?php $qrSrc = $qr_oficial ? asset('storage/'.$qr_oficial) : null; ?>
                <?php if($qrSrc): ?>
                    <img id="qr_image" src="<?php echo e($qrSrc); ?>" class="mx-auto w-48 h-48 object-contain border p-2 bg-white rounded shadow-sm" alt="QR CAPPIAS">
                <?php else: ?>
                    <div id="qr_placeholder" class="mx-auto w-40 h-40 bg-yellow-50 border-2 border-dashed border-yellow-300 rounded flex flex-col items-center justify-center text-yellow-700 p-3">
                        <i class="fas fa-qrcode text-3xl mb-2"></i>
                        <p class="text-[10px] font-semibold text-center">QR no configurado</p>
                        <p class="text-[9px] text-center mt-1">Contacte al Administrador</p>
                        <img id="qr_image" class="hidden mx-auto w-full h-full object-contain" alt="QR temporal">
                    </div>
                <?php endif; ?>
                <div class="mt-4 pt-3 border-t border-blue-200">
                    <p class="text-xs text-red-600 font-semibold mb-2"><i class="fas fa-exclamation-triangle"></i> ¿El QR no funciona?</p>
                    <label for="qr_alternativo" class="cursor-pointer inline-block bg-white text-blue-600 border border-blue-300 px-3 py-1.5 rounded-lg hover:bg-blue-50 transition text-xs font-semibold shadow-sm">
                        <i class="fas fa-upload mr-1"></i> Subir QR temporal
                    </label>
                    <input type="file" id="qr_alternativo" name="qr_alternativo" accept="image/*" class="hidden" onchange="cambiarQR(event)">
                </div>
                <label class="flex items-center justify-center gap-2 mt-4 cursor-pointer">
                    <input type="checkbox" name="confirmar_qr" value="1" class="w-5 h-5 text-blue-600 rounded" <?php if(old('confirmar_qr')): echo 'checked'; endif; ?>>
                    <span class="font-bold text-blue-800 text-sm">Confirmo que el pago ya fue recibido</span>
                </label>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg mb-6 flex justify-between items-center border border-gray-200">
                <span class="text-lg font-bold text-gray-700">TOTAL A PAGAR:</span>
                <span id="total-venta" class="text-2xl font-extrabold text-green-600">Bs. <?php echo e(number_format($costo ?? 0, 2)); ?></span>
            </div>

            <?php if(Auth::user()->hasRole('Directiva')): ?>
            <div id="contenedor_forzar" class="hidden mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                <label class="flex items-center gap-2 text-sm font-semibold text-red-700">
                    <input type="checkbox" id="forzar_inscripcion" name="forzar_inscripcion" value="1" class="rounded" <?php if(old('forzar_inscripcion')): echo 'checked'; endif; ?>>
                    Forzar inscripción fuera de fecha (Solo Directiva)
                </label>
                <p class="text-xs text-red-600 mt-1">La fecha límite de inscripción para este grupo ya venció.</p>
            </div>
            <?php endif; ?>
            <button type="submit" class="w-full bg-green-600 px-4 py-2 rounded-lg font-semibold text-white shadow-sm transition-colors duration-200 hover:bg-green-700 dark:hover:bg-green-500"><i class="fas fa-check mr-2" aria-hidden="true"></i> Registrar Inscripción</button>
        </form>
    <?php endif; ?>
</div>
<script>
    function actualizarGrupos() {
        const cursoId = document.getElementById('id_curso').value;
        const grupo = document.getElementById('id_horario_curso');
        const grupoSeleccionado = grupo.value;

        Array.from(grupo.options).forEach(function (option) {
            if (!option.dataset.cursoId) {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const disponible = option.dataset.cursoId === cursoId;
            option.hidden = !disponible;
            option.disabled = !disponible;
        });

        if (grupo.selectedOptions.length && grupo.selectedOptions[0].dataset.cursoId !== cursoId) {
            grupo.value = '';
        } else if (grupoSeleccionado) {
            grupo.value = grupoSeleccionado;
        }
    }

    function costoSeleccionado() {
        const opcion = document.getElementById('id_horario_curso').selectedOptions[0];
        return parseFloat(opcion?.dataset.costo || '0') || 0;
    }

    function obtenerCosto() {
        const horario = document.getElementById('id_horario_curso');
        return Number(horario?.selectedOptions[0]?.dataset.costo ?? costoSeleccionado?.() ?? 0);
    }

    function actualizarVisibilidadForzar() {
        const contenedor = document.getElementById('contenedor_forzar');
        const checkbox = document.getElementById('forzar_inscripcion');
        if (!contenedor) return;
        const opcion = document.getElementById('id_horario_curso')?.selectedOptions[0];
        const fechaLimite = opcion?.dataset.fechaLimite || '';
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

    function calcularMixto() {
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
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const image = document.getElementById('qr_image');
                image.src = e.target.result;
                image.classList.remove('hidden');
                document.getElementById('qr_placeholder')?.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    const selectorCurso = document.getElementById('id_curso');
    if (selectorCurso) {
        selectorCurso.addEventListener('change', function () {
            document.getElementById('id_horario_curso').value = '';
            actualizarGrupos();
        });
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
            if (response.status === 404) { if (idAlumnoInput) idAlumnoInput.value = ''; mostrarMensajeAlumno('CI no encontrado. Puedes registrar un alumno nuevo.', 'text-blue-700'); return; }
            if (!response.ok) return;
            const data = await response.json();
            if (!data.encontrado) { if (idAlumnoInput) idAlumnoInput.value = ''; mostrarMensajeAlumno('CI no encontrado. Puedes registrar un alumno nuevo.', 'text-blue-700'); return; }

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

    ['nombres_alumno', 'ci_alumno', 'edad_alumno', 'telefono_alumno'].forEach(function (id) {
        const el = document.getElementById(id);
        if (!el || el.readOnly) return;
        el.setAttribute('readonly', 'readonly');
        const unlock = function () { el.removeAttribute('readonly'); };
        el.addEventListener('focus', unlock, { once: true });
        el.addEventListener('pointerdown', unlock, { once: true });
    });
    document.getElementById('id_horario_curso')?.addEventListener('change', actualizarVisibilidadForzar);

    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('metodo_pago')) {
            actualizarPago();
        }
        if (selectorCurso) {
            actualizarGrupos();
        }
        actualizarVisibilidadForzar();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/alumnos/inscribir.blade.php ENDPATH**/ ?>
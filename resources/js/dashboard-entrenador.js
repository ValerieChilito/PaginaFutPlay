document.addEventListener('DOMContentLoaded', () => {
    const A = FutPlayAuth;

    // 1. Solo entra un ENTRENADOR; los demás roles van a su propio panel
    const usuarioActivo = A.protegerPagina('entrenador');
    if (!usuarioActivo) return;

    // Nombre
    const elNombre = document.getElementById('nombre-entrenador');
    if (elNombre) elNombre.textContent = usuarioActivo.nombre || 'Entrenador';

    // Estado actual
    const selectEstado = document.getElementById('selectEstadoEntrenador');
    if (selectEstado) {
        selectEstado.value = usuarioActivo.estado || 'Disponible';
        selectEstado.addEventListener('change', (e) => {
            usuarioActivo.estado = e.target.value;
            localStorage.setItem('usuarioSesion', JSON.stringify(usuarioActivo));
            Swal.fire({ icon: 'info', title: 'Estado Actualizado', text: `Tu estado ahora es: ${e.target.value}`, confirmButtonColor: '#2a9d8f' });
        });
    }

    // Renderizados iniciales
    renderizarOfertas();
    renderizarRespuestas();
    renderizarEquipos(usuarioActivo);
    renderizarEjercicios();

    // Registro de Nuevo Equipo
    const formEquipo = document.getElementById('form-nuevo-equipo');
    if (formEquipo) {
        formEquipo.addEventListener('submit', (e) => {
            e.preventDefault();

            const nuevoEquipo = {
                id: Date.now(),
                nombre: document.getElementById('nombreEquipo').value.trim(),
                localidad: document.getElementById('localidadEquipo').value.trim(),
                cancha: document.getElementById('canchaEquipo').value.trim(),
                dias: document.getElementById('diasEntreno').value.trim(),
                hora: document.getElementById('horaEntreno').value,
                categoria: document.getElementById('categoriaEdad').value
            };

            if (!usuarioActivo.equipos) usuarioActivo.equipos = [];
            usuarioActivo.equipos.push(nuevoEquipo);
            localStorage.setItem('usuarioSesion', JSON.stringify(usuarioActivo));

            Swal.fire({ icon: 'success', title: '¡Equipo Registrado!', text: `Se asignó el horario y sede para ${nuevoEquipo.nombre}`, confirmButtonColor: '#2a9d8f' });

            formEquipo.reset();
            renderizarEquipos(usuarioActivo);
        });
    }

    // Filtro de ejercicios según la edad
    const filtroEdad = document.getElementById('filtroEdadPlan');
    if (filtroEdad) filtroEdad.addEventListener('change', renderizarEjercicios);

    // Cerrar sesión
    const btnLogout = document.getElementById('btn-cerrar-sesion');
    if (btnLogout) {
        btnLogout.addEventListener('click', () => {
            Swal.fire({
                title: '¿Cerrar sesión?', text: 'Saldrás del panel de entrenador.', icon: 'question',
                showCancelButton: true, confirmButtonColor: '#e76f51', cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, salir', cancelButtonText: 'Cancelar'
            }).then((result) => { if (result.isConfirmed) A.cerrarSesion(); });
        });
    }
});

// ===================== Ofertas de los organizadores =====================
// El organizador publica el torneo (fecha, sede, cupo y la tarifa del entrenador);
// aquí el entrenador solo MIRA las opciones y decide si las acepta o las rechaza.
const miSesion = () => JSON.parse(localStorage.getItem('usuarioSesion'));
const misRespuestas = () => {
    const yo = FutPlayAuth.normalizarCorreo(miSesion().correo);
    return FutPlayAuth.datos.leer('respuestasEntrenador').filter(r => FutPlayAuth.normalizarCorreo(r.correo) === yo);
};

function renderizarOfertas() {
    const contenedor = document.getElementById('contenedor-notificaciones');
    if (!contenedor) return;
    const A = FutPlayAuth;

    const respondidos = misRespuestas().map(r => r.torneoId);
    const pendientes = A.datos.leer('torneos').filter(t => !respondidos.includes(t.id));

    if (pendientes.length === 0) {
        contenedor.innerHTML = `<p style="color:#777;">No hay torneos nuevos por revisar. Cuando un organizador publique uno, aparecerá aquí.</p>`;
        return;
    }

    contenedor.innerHTML = pendientes.map(t => {
        const tarifaOk = !A.errorPago('entrenador', t.tarifaEntrenador, 'x');
        return `
        <div class="notif-card">
            <div>
                <strong><i class="fa-solid fa-trophy"></i> ${A.esc(t.nombre)}</strong>
                — organiza ${A.esc(t.organizadorNombre || t.organizador)}
                <br><span style="color:#555; font-size:0.9rem;">
                    <i class="fa-solid fa-location-dot"></i> ${A.esc(t.sede)} &nbsp;|&nbsp;
                    <i class="fa-regular fa-calendar"></i> Inicia ${A.esc(t.fecha)} &nbsp;|&nbsp;
                    <i class="fa-solid fa-users"></i> ${A.esc(t.cupo)} equipos
                </span>
                <br><span style="color:#d35400; font-weight:bold;">
                    Pago ofrecido al entrenador: ${t.tarifaEntrenador ? A.formatoCOP(t.tarifaEntrenador) + ' / mes' : 'No definido'}
                </span>
            </div>
            <div style="display:flex; gap:8px;">
                <button onclick="responderOferta(${t.id}, true)" class="btn-green" ${tarifaOk ? '' : 'disabled title="El organizador aún no definió una tarifa válida"'}><i class="fa-solid fa-check"></i> Aceptar</button>
                <button onclick="responderOferta(${t.id}, false)" style="background:#e76f51; color:white; border:none; padding:8px 12px; border-radius:6px; cursor:pointer;"><i class="fa-solid fa-xmark"></i> Rechazar</button>
            </div>
        </div>`;
    }).join('');
}

window.responderOferta = function (torneoId, aceptada) {
    const A = FutPlayAuth;
    const torneo = A.datos.leer('torneos').find(t => t.id === torneoId);
    if (!torneo) return;
    if (aceptada && A.errorPago('entrenador', torneo.tarifaEntrenador, 'La tarifa')) {
        return Swal.fire('Tarifa no válida', 'Esta oferta no tiene una tarifa válida para entrenador.', 'warning');
    }
    const yo = miSesion();
    const todas = A.datos.leer('respuestasEntrenador')
        .filter(r => !(r.torneoId === torneoId && A.normalizarCorreo(r.correo) === A.normalizarCorreo(yo.correo)));
    todas.push({
        id: Date.now(), torneoId, torneo: torneo.nombre,
        organizador: torneo.organizadorNombre || torneo.organizador,
        sede: torneo.sede, fechaTorneo: torneo.fecha, pago: torneo.tarifaEntrenador,
        correo: yo.correo, nombre: yo.nombre,
        estado: aceptada ? 'aceptada' : 'rechazada',
        fecha: new Date().toLocaleDateString('es-CO')
    });
    A.datos.guardar('respuestasEntrenador', todas);
    renderizarOfertas();
    renderizarRespuestas();

    Swal.fire({
        icon: aceptada ? 'success' : 'info',
        title: aceptada ? '¡Oferta aceptada!' : 'Oferta rechazada',
        text: aceptada ? `Te vinculaste al torneo ${torneo.nombre}. El organizador ya lo ve.` : 'Has declinado la propuesta.',
        confirmButtonColor: '#2a9d8f'
    });
};

function renderizarRespuestas() {
    const tbody = document.getElementById('tabla-torneos-postulacion');
    if (!tbody) return;
    const A = FutPlayAuth;
    const lista = misRespuestas();
    if (!lista.length) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; color:#888; padding:20px;">Aún no has respondido ninguna oferta.</td></tr>`;
        return;
    }
    tbody.innerHTML = lista.map(r => `
        <tr>
            <td><strong>${A.esc(r.torneo)}</strong></td>
            <td>${A.esc(r.organizador)}</td>
            <td>${A.esc(r.sede)}<br><small>Inicia ${A.esc(r.fechaTorneo)}</small></td>
            <td>${r.pago ? A.formatoCOP(r.pago) + ' / mes' : '—'}</td>
            <td><span class="status-badge ${r.estado === 'aceptada' ? 'status-disponible' : 'status-nodisponible'}">${r.estado === 'aceptada' ? 'Aceptada' : 'Rechazada'}</span></td>
            <td><button onclick="reconsiderarOferta(${r.id})" class="btn-action-sm"><i class="fa-solid fa-rotate-left"></i> Cambiar decisión</button></td>
        </tr>`).join('');
}

window.reconsiderarOferta = function (idRespuesta) {
    const A = FutPlayAuth;
    A.datos.guardar('respuestasEntrenador', A.datos.leer('respuestasEntrenador').filter(r => r.id !== idRespuesta));
    renderizarOfertas();
    renderizarRespuestas();
};

// Render Equipos
function renderizarEquipos(usuario) {
    const tbody = document.getElementById('tabla-equipos-entrenador');
    if (!tbody) return;

    const equipos = usuario.equipos || [];

    if (equipos.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:#888;">No has configurado ningún equipo aún.</td></tr>`;
        return;
    }

    tbody.innerHTML = equipos.map(eq => `
        <tr>
            <td><strong>${FutPlayAuth.esc(eq.nombre)}</strong></td>
            <td>${FutPlayAuth.esc(eq.localidad)} - ${FutPlayAuth.esc(eq.cancha)}</td>
            <td>${FutPlayAuth.esc(eq.dias)} a las ${FutPlayAuth.esc(eq.hora)}</td>
            <td><span class="status-badge status-disponible">${FutPlayAuth.esc(eq.categoria)}</span></td>
            <td>
                <button onclick="eliminarEquipo(${eq.id})" class="btn-action-sm" style="background:#e76f51;"><i class="fa-solid fa-trash"></i></button>
            </td>
        </tr>
    `).join('');
}

window.eliminarEquipo = function(id) {
    const usuarioActivo = JSON.parse(localStorage.getItem('usuarioSesion'));
    usuarioActivo.equipos = (usuarioActivo.equipos || []).filter(e => e.id !== id);
    localStorage.setItem('usuarioSesion', JSON.stringify(usuarioActivo));
    renderizarEquipos(usuarioActivo);
};

// Ejercicios recomendados por categoría de edad
function renderizarEjercicios() {
    const cat = document.getElementById('filtroEdadPlan').value;
    const contenedor = document.getElementById('detalle-ejercicios-categoria');
    if (!contenedor) return;

    let html = '';
    if (cat.includes('Infantil')) {
        html = `
            <div style="background:#f8f9fa; padding:15px; border-radius:8px;">
                <h4 style="color:#2a9d8f; margin-top:0;"><i class="fa-solid fa-child"></i> Rutina Recomendada: Iniciación y Juego Ludotécnico</h4>
                <ul>
                    <li><strong>Coordinación y Agilidad:</strong> Circuitos de aros, estacas y saltos suaves (20 min).</li>
                    <li><strong>Pases y Control:</strong> Pases en parejas con balón liviano N° 4 (20 min).</li>
                    <li><strong>Partido Recreativo:</strong> Juego adaptado 5v5 enfocado en diversión y reglas básicas (30 min).</li>
                </ul>
            </div>`;
    } else if (cat.includes('Juvenil')) {
        html = `
            <div style="background:#f8f9fa; padding:15px; border-radius:8px;">
                <h4 style="color:#2a9d8f; margin-top:0;"><i class="fa-solid fa-person-running"></i> Rutina Recomendada: Perfeccionamiento Técnico y Físico</h4>
                <ul>
                    <li><strong>Resistencia Aeróbica:</strong> Intervalados con cambios de dirección y velocidad (25 min).</li>
                    <li><strong>Posicionamiento Táctico:</strong> Basculación defensiva y salidas en velocidad (30 min).</li>
                    <li><strong>Definición:</strong> Tiros a puerta bajo presión y centros por banda (25 min).</li>
                </ul>
            </div>`;
    } else {
        html = `
            <div style="background:#f8f9fa; padding:15px; border-radius:8px;">
                <h4 style="color:#2a9d8f; margin-top:0;"><i class="fa-solid fa-dumbbell"></i> Rutina Recomendada: Rendimiento y Estrategia Competitiva</h4>
                <ul>
                    <li><strong>Trabajo de Presión Alta:</strong> Rondo de tenencia de balón 8v2 a alta intensidad (20 min).</li>
                    <li><strong>Estrategia a Balón Parado:</strong> Tiros libres, tiros de esquina ofensivos/defensivos (30 min).</li>
                    <li><strong>Fútbol Formal 11v11:</strong> Aplicación de la táctica de partido con análisis en tiempo real (40 min).</li>
                </ul>
            </div>`;
    }
    contenedor.innerHTML = html;
}


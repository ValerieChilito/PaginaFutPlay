document.addEventListener('DOMContentLoaded', () => {
    // 1. Validar sesión y rol (si es de otro rol, lo manda a SU panel)
    const usuarioActivo = FutPlayAuth.protegerPagina('organizador');
    if (!usuarioActivo) return;

    // 2. Mostrar Nombre del Organizador
    const elNombre = document.getElementById('nombre-organizador');
    if (elNombre) {
        elNombre.textContent = usuarioActivo.nombre || 'Organizador';
    }

    // 3. Cargar Torneos Iniciales
    renderizarTorneos();
    renderizarInscritos();
    iniciarFormArbitros(usuarioActivo);

    // 4. Formulario Crear Torneo con SweetAlert2
    const formTorneo = document.getElementById('form-crear-torneo');
    if (formTorneo) {
        formTorneo.addEventListener('submit', (e) => {
            e.preventDefault();

            const nombre = document.getElementById('nombreTorneo').value.trim();
            const sede = document.getElementById('sedeTorneo').value.trim();
            const fecha = document.getElementById('fechaInicio').value;
            const cupo = document.getElementById('cupoEquipos').value;
            const tarifaEntrenador = document.getElementById('tarifaEntrenador').value;
            const honorarios = document.getElementById('honorariosOrganizador').value;

            // Validaciones de negocio (no se confía solo en los atributos HTML)
            const A = FutPlayAuth;
            const error = (nombre.replace(/\s/g, '').length < 3 && 'El nombre del torneo es muy corto.')
                || A.errorCupo(cupo)
                || A.errorPago('entrenador', tarifaEntrenador, 'El pago al entrenador')
                || A.errorPago('organizador', honorarios, 'Tus honorarios');
            if (error) return Swal.fire({ icon: 'warning', title: 'Revisa los datos', text: error, confirmButtonColor: '#2a9d8f' });
            if (!sede) return Swal.fire({ icon: 'warning', title: 'Falta la sede', confirmButtonColor: '#2a9d8f' });
            if (!fecha) return Swal.fire({ icon: 'warning', title: 'Falta la fecha de inicio', confirmButtonColor: '#2a9d8f' });

            const nuevoTorneo = {
                id: Date.now(),
                nombre: nombre,
                sede: sede,
                fecha: fecha,
                cupo: Number(cupo),
                tarifaEntrenador: Number(tarifaEntrenador),
                honorarios: Number(honorarios),
                organizador: usuarioActivo.correo,
                organizadorNombre: usuarioActivo.nombre
            };

            // Publicar también en la lista compartida (la ven los jugadores)
            const publicos = FutPlayAuth.datos.leer('torneos');
            publicos.push(nuevoTorneo);
            FutPlayAuth.datos.guardar('torneos', publicos);

            // Guardar torneo
            if (!usuarioActivo.misTorneos) {
                usuarioActivo.misTorneos = [];
            }
            usuarioActivo.misTorneos.push(nuevoTorneo);
            localStorage.setItem('usuarioSesion', JSON.stringify(usuarioActivo));

            // Alerta visual agradable
            Swal.fire({
                icon: 'success',
                title: '¡Torneo Publicado!',
                text: `El torneo "${nombre}" ha sido publicado con éxito.`,
                confirmColor: '#2a9d8f'
            });

            formTorneo.reset();
            renderizarTorneos();
        });
    }

    // 5. Botón Cerrar Sesión con SweetAlert2
    const btnLogout = document.getElementById('btn-cerrar-sesion');
    if (btnLogout) {
        btnLogout.addEventListener('click', () => {
            Swal.fire({
                title: '¿Cerrar sesión?',
                text: 'Saldrás de tu panel de organizador.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#e76f51',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, salir',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    FutPlayAuth.cerrarSesion();
                }
            });
        });
    }
});

// Renderizado de tabla
function renderizarTorneos() {
    const usuarioActivo = JSON.parse(localStorage.getItem('usuarioSesion'));
    llenarSelectTorneos();
    const tbody = document.getElementById('tabla-torneos-organizador');
    if (!tbody) return;

    const torneos = usuarioActivo.misTorneos || [];

    if (torneos.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" style="text-align:center; padding:20px; color:#888;">
                    No has publicado ningún torneo aún.
                </td>
            </tr>`;
        return;
    }

    const respuestas = FutPlayAuth.datos.leer('respuestasEntrenador');
    const aceptaron = t => respuestas.filter(r => r.torneoId === t.id && r.estado === 'aceptada').map(r => FutPlayAuth.esc(r.nombre));
    const cop = n => n ? FutPlayAuth.formatoCOP(n) : '—';

    tbody.innerHTML = torneos.map(t => `
        <tr>
            <td><strong>${FutPlayAuth.esc(t.nombre)}</strong></td>
            <td>${FutPlayAuth.esc(t.sede)}</td>
            <td>${FutPlayAuth.esc(t.fecha)}</td>
            <td>${FutPlayAuth.esc(t.cupo)} Equipos</td>
            <td>${cop(t.tarifaEntrenador)}</td>
            <td>${cop(t.honorarios)}</td>
            <td>${aceptaron(t).join(', ') || '<span style="color:#888;">Ninguno aún</span>'}</td>
            <td>
                <button onclick="eliminarTorneo(${t.id})" class="btn-del-sm">
                    <i class="fa-solid fa-trash"></i> Eliminar
                </button>
            </td>
        </tr>
    `).join('');
}

// Eliminar Torneo
window.eliminarTorneo = function(id) {
    Swal.fire({
        title: '¿Eliminar torneo?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e76f51',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const usuarioActivo = JSON.parse(localStorage.getItem('usuarioSesion'));
            usuarioActivo.misTorneos = (usuarioActivo.misTorneos || []).filter(t => t.id !== id);
            localStorage.setItem('usuarioSesion', JSON.stringify(usuarioActivo));
            FutPlayAuth.datos.guardar('torneos', FutPlayAuth.datos.leer('torneos').filter(t => t.id !== id));
            FutPlayAuth.datos.guardar('respuestasEntrenador', FutPlayAuth.datos.leer('respuestasEntrenador').filter(r => r.torneoId !== id));
            renderizarTorneos();
            renderizarInscritos();
            Swal.fire('Eliminado', 'El torneo ha sido eliminado.', 'success');
        }
    });
};

// ===== Sección: Solicitar Árbitros =====
function llenarSelectTorneos() {
    const sel = document.getElementById('torneoConvocatoria');
    if (!sel) return;
    const u = JSON.parse(localStorage.getItem('usuarioSesion'));
    const torneos = (u && u.misTorneos) || [];
    sel.innerHTML = torneos.length
        ? torneos.map(t => `<option value="${t.id}">${FutPlayAuth.esc(t.nombre)}</option>`).join('')
        : '<option value="">Primero publica un torneo</option>';
}

function iniciarFormArbitros(usuario) {
    const form = document.getElementById('form-solicitar-arbitro');
    if (!form) return;
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const u = JSON.parse(localStorage.getItem('usuarioSesion'));
        const torneo = (u.misTorneos || []).find(t => String(t.id) === document.getElementById('torneoConvocatoria').value);
        if (!torneo) return Swal.fire('Sin torneo', 'Publica un torneo antes de solicitar árbitros.', 'info');

        const pago = Number(document.getElementById('pagoArbitro').value);
        const errPago = FutPlayAuth.errorPago('arbitro', pago, 'El pago por partido');
        if (errPago) return Swal.fire('Revisa el pago', errPago, 'warning');
        const lista = FutPlayAuth.datos.leer('convocatorias');
        lista.push({
            id: Date.now(), torneo: torneo.nombre, sede: torneo.sede,
            fecha: document.getElementById('fechaPartidoConv').value,
            pago: '$' + pago.toLocaleString('es-CO') + ' COP',
            organizador: u.correo
        });
        FutPlayAuth.datos.guardar('convocatorias', lista);
        form.reset();
        llenarSelectTorneos();
        Swal.fire({ icon: 'success', title: 'Convocatoria publicada', text: 'Los árbitros ya pueden postularse desde su panel.' });
    });
}

// ===== Sección: Equipos Inscritos =====
function renderizarInscritos() {
    const tbody = document.getElementById('tabla-inscritos');
    if (!tbody) return;
    const u = JSON.parse(localStorage.getItem('usuarioSesion'));
    const ids = ((u && u.misTorneos) || []).map(t => t.id);
    const inscritos = FutPlayAuth.datos.leer('inscripciones').filter(i => ids.includes(i.torneoId));
    tbody.innerHTML = inscritos.length ? inscritos.map(i => `
        <tr>
            <td><strong>${FutPlayAuth.esc(i.equipo)}</strong></td>
            <td>${FutPlayAuth.esc(i.torneo)}</td>
            <td>${FutPlayAuth.esc(i.jugador)}</td>
            <td>${FutPlayAuth.esc(i.fecha)}</td>
        </tr>`).join('') : `
        <tr><td colspan="4" style="text-align:center; padding:20px; color:#888;">
            Aún no hay equipos inscritos en tus torneos.</td></tr>`;
}

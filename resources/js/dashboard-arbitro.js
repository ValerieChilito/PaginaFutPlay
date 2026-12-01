document.addEventListener('DOMContentLoaded', () => {
    // 1. Validar sesión y rol (si es de otro rol, lo manda a SU panel)
    const usuarioActivo = FutPlayAuth.protegerPagina('arbitro');
    if (!usuarioActivo) return;

    // 2. Mostrar Nombre del Árbitro
    const elNombre = document.getElementById('nombre-arbitro');
    if (elNombre) {
        elNombre.textContent = usuarioActivo.nombre || 'Árbitro / Juez';
    }

    // 3. Cargar datos de Perfil Arbitral si existen
    if (usuarioActivo.perfilArbitral) {
        document.getElementById('categoriaArbitro').value = usuarioActivo.perfilArbitral.categoria || 'Aficionado / Local';
        document.getElementById('experienciaAnos').value = usuarioActivo.perfilArbitral.experiencia || '';
        document.getElementById('tarifaPartido').value = usuarioActivo.perfilArbitral.tarifa || '';
    }

    // Guardar Formulario de Perfil
    const formPerfil = document.getElementById('form-perfil-arbitral');
    if (formPerfil) {
        formPerfil.addEventListener('submit', (e) => {
            e.preventDefault();
            const errTarifa = FutPlayAuth.errorPago('arbitro', document.getElementById('tarifaPartido').value, 'La tarifa por partido');
            if (errTarifa) return Swal.fire({ icon: 'warning', title: 'Tarifa no válida', text: errTarifa, confirmButtonColor: '#e67e22' });
            usuarioActivo.perfilArbitral = {
                categoria: document.getElementById('categoriaArbitro').value,
                experiencia: document.getElementById('experienciaAnos').value,
                tarifa: document.getElementById('tarifaPartido').value
            };
            localStorage.setItem('usuarioSesion', JSON.stringify(usuarioActivo));

            Swal.fire({
                icon: 'success',
                title: 'Perfil Arbitral Actualizado',
                text: 'Tus preferencias de juzgamiento se guardaron correctamente.',
                confirmColor: '#e67e22'
            });
        });
    }

    // 4. Inicializar tablas
    renderizarConvocatorias();
    renderizarPartidosAsignados();

    // 5. Botón Cerrar Sesión con SweetAlert2
    const btnLogout = document.getElementById('btn-cerrar-sesion');
    if (btnLogout) {
        btnLogout.addEventListener('click', () => {
            Swal.fire({
                title: '¿Cerrar sesión?',
                text: 'Saldrás del panel de árbitros.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d35400',
                cancelButtonColor: '#7f8c8d',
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

// Datos simulados de convocatorias públicas
let convocatoriasDemo = [
    { id: 101, torneo: 'Copa Ciudad de Bogotá', fecha: '2026-10-05', sede: 'Canchas El Campincito', pago: '$80.000 COP' },
    { id: 102, torneo: 'Torneo Nocturno ADSO', fecha: '2026-10-12', sede: 'Complejo Deportivo Norte', pago: '$95.000 COP' },
    { id: 103, torneo: 'Liga Juvenil FutPlay', fecha: '2026-10-18', sede: 'Sede Chapinero', pago: '$75.000 COP' }
];

// Convocatorias de ejemplo + las que publican los organizadores
function todasConvocatorias() {
    return [...convocatoriasDemo, ...FutPlayAuth.datos.leer('convocatorias')];
}

function renderizarConvocatorias() {
    const tbody = document.getElementById('tabla-convocatorias-arbitros');
    if (!tbody) return;

    const convocatorias = todasConvocatorias();
    if (convocatorias.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; padding:20px; color:#888;">No hay convocatorias disponibles en este momento.</td></tr>`;
        return;
    }

    tbody.innerHTML = convocatorias.map(c => `
        <tr>
            <td><strong>${FutPlayAuth.esc(c.torneo)}</strong></td>
            <td>${FutPlayAuth.esc(c.fecha)}</td>
            <td>${FutPlayAuth.esc(c.sede)}</td>
            <td><span class="badge-pago">${FutPlayAuth.esc(c.pago)}</span></td>
            <td>
                <button onclick="postularAConvocatoria(${c.id})" class="btn-orange">
                    <i class="fa-solid fa-paper-plane"></i> Postularme
                </button>
            </td>
        </tr>
    `).join('');
}

// Postularse a torneo con SweetAlert2 con cuadro de texto interactivo
window.postularAConvocatoria = function(id) {
    const conv = todasConvocatorias().find(c => c.id === id);
    if (!conv) return;

    Swal.fire({
        title: `Postulación: ${conv.torneo}`,
        html: `
            <p style="font-size:0.9rem; color:#555;">Sede: <strong>${conv.sede}</strong> | Pago: <strong>${conv.pago}</strong></p>
            <textarea id="swal-mensaje-postulacion" class="swal2-textarea" placeholder="Escribe observaciones adicionales para el organizador (opcional)..." style="width: 80%;"></textarea>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#e67e22',
        cancelButtonColor: '#7f8c8d',
        confirmButtonText: 'Enviar Postulación',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const nota = document.getElementById('swal-mensaje-postulacion').value;
            const usuarioActivo = JSON.parse(localStorage.getItem('usuarioSesion'));

            if (!usuarioActivo.postulaciones) usuarioActivo.postulaciones = [];
            usuarioActivo.postulaciones.push({
                convocatoriaId: conv.id,
                torneo: conv.torneo,
                nota: nota,
                fechaPostulacion: new Date().toLocaleDateString()
            });

            localStorage.setItem('usuarioSesion', JSON.stringify(usuarioActivo));

            Swal.fire({
                icon: 'success',
                title: '¡Postulación Enviada!',
                text: `El organizador de "${conv.torneo}" evaluará tu solicitud.`,
                confirmColor: '#e67e22'
            });
        }
    });
};

// Partidos asignados por defecto
function renderizarPartidosAsignados() {
    const usuarioActivo = JSON.parse(localStorage.getItem('usuarioSesion'));
    const tbody = document.getElementById('tabla-partidos-asignados');
    if (!tbody) return;

    const asignados = usuarioActivo.partidosAsignados || [
        { id: 501, fecha: '2026-10-02 15:00', torneo: 'Copa Interlocal', encuentro: 'Titanes FC vs Real Bogotá', cancha: 'Cancha 2 - Norte', estado: 'Programado' }
    ];

    if (asignados.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:20px; color:#888;">No tienes partidos asignados actualmente.</td></tr>`;
        return;
    }

    tbody.innerHTML = asignados.map(p => `
        <tr>
            <td>${p.fecha}</td>
            <td><strong>${p.torneo}</strong></td>
            <td>${p.encuentro}</td>
            <td>${p.cancha}</td>
            <td><span style="background:#fef5ec; color:#d35400; padding:4px 8px; border-radius:4px; font-weight:bold; font-size:0.85rem;">${p.estado}</span></td>
            <td>
                <button onclick="registrarPlanilla(${p.id})" class="btn-action-sm">
                    <i class="fa-solid fa-file-pen"></i> Llenar Planilla
                </button>
            </td>
        </tr>
    `).join('');
}

// Modal interactivo para llenar la planilla oficial del partido
window.registrarPlanilla = function(idPartido) {
    Swal.fire({
        title: 'Planilla Oficial del Partido',
        html: `
            <div style="display:flex; flex-direction:column; gap:10px; text-align:left;">
                <label style="font-weight:bold; font-size:0.85rem;">Marcador Final (Goles Local - Visitante):</label>
                <div style="display:flex; gap:10px;">
                    <input id="swal-goles-local" type="number" min="0" placeholder="Local" class="swal2-input" style="margin:0;">
                    <input id="swal-goles-visitante" type="number" min="0" placeholder="Visitante" class="swal2-input" style="margin:0;">
                </div>
                <label style="font-weight:bold; font-size:0.85rem; margin-top:5px;">Tarjetas Amarillas:</label>
                <input id="swal-amarillas" type="number" min="0" placeholder="Cantidad de amarillas" class="swal2-input" style="margin:0;">
                <label style="font-weight:bold; font-size:0.85rem; margin-top:5px;">Tarjetas Rojas / Expulsiones:</label>
                <input id="swal-rojas" type="number" min="0" placeholder="Cantidad de rojas" class="swal2-input" style="margin:0;">
                <label style="font-weight:bold; font-size:0.85rem; margin-top:5px;">Observaciones del Árbitro:</label>
                <textarea id="swal-observaciones" class="swal2-textarea" style="margin:0; width:100%;" placeholder="Novedades o conducta del partido..."></textarea>
            </div>
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonColor: '#e67e22',
        cancelButtonColor: '#7f8c8d',
        confirmButtonText: 'Guardar y Finalizar Partido',
        cancelButtonText: 'Cancelar',
        preConfirm: () => {
            const gl = document.getElementById('swal-goles-local').value;
            const gv = document.getElementById('swal-goles-visitante').value;
            if (gl === '' || gv === '') {
                Swal.showValidationMessage('Por favor ingresa el marcador del partido.');
                return false;
            }
            return {
                golesLocal: gl,
                golesVisitante: gv,
                amarillas: document.getElementById('swal-amarillas').value || 0,
                rojas: document.getElementById('swal-rojas').value || 0,
                observaciones: document.getElementById('swal-observaciones').value || 'Sin novedades'
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: 'success',
                title: 'Planilla Guardada',
                text: `Resultado final: ${result.value.golesLocal} - ${result.value.golesVisitante}. La planilla ha sido enviada al organizador.`,
                confirmColor: '#e67e22'
            });
        }
    });
};
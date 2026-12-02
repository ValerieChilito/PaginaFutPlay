document.addEventListener('DOMContentLoaded', () => {
    const rutas = window.FUTPLAY_RUTAS || {};
    const datos = JSON.parse(document.getElementById('datos-inicio').textContent);
    const escapar = (texto) => String(texto ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    document.getElementById('cardGestion').addEventListener('click', () => {
        Swal.fire({
            title: '<strong>Gestión de Equipos</strong>',
            icon: 'info',
            html: `
                <p class="modal-izquierda">Para gestionar un equipo necesitas tener una cuenta activa. Desde aquí podrás:</p>
                <ul class="modal-lista">
                    <li>Inscribir tu plantilla de jugadores.</li>
                    <li>Subir tu escudo y colores corporativos.</li>
                    <li>Asignar director técnico.</li>
                </ul>
            `,
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión',
            cancelButtonText: '<i class="fa-solid fa-user-plus"></i> Registrarse',
            confirmButtonColor: '#2d6a4f',
            cancelButtonColor: '#52b788',
        }).then((resultado) => {
            if (resultado.isConfirmed) {
                window.location.href = rutas.login || '/login';
            } else if (resultado.dismiss === Swal.DismissReason.cancel) {
                window.location.href = rutas.registro || '/registro';
            }
        });
    });

    document.getElementById('cardPosiciones').addEventListener('click', () => {
        const filas = datos.posiciones.map((equipo) => `
            <tr>
                <td class="izquierda">⚽ ${escapar(equipo.nombre)}</td>
                <td>${escapar(equipo.pj)}</td>
                <td>${escapar(equipo.pg)}</td>
                <td><b>${escapar(equipo.pts)}</b></td>
            </tr>`).join('');

        Swal.fire({
            title: '<strong>Tabla de Posiciones Generales</strong>',
            icon: 'info',
            html: datos.posiciones.length
                ? `<table class="modal-tabla"><thead><tr><th>Equipo</th><th>PJ</th><th>PG</th><th>PTS</th></tr></thead><tbody>${filas}</tbody></table>
                   <p class="modal-nota">Regístrate para ver detalles de goleadores y tarjetas.</p>`
                : '<p>Aún no hay resultados registrados. ¡Vuelve cuando comiencen los torneos!</p>',
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#2d6a4f',
        });
    });

    document.getElementById('cardProgramacion').addEventListener('click', () => {
        const bloques = datos.partidos.map((partido) => `
            <div class="modal-bloque">
                <strong>${escapar(partido.local)} vs ${escapar(partido.visitante)}</strong><br>
                <small>📅 ${escapar(partido.fecha)} - ${escapar(String(partido.hora).slice(0, 5))} | 🏟️ ${escapar(partido.cancha)}</small>
            </div>`).join('');

        Swal.fire({
            title: '<strong>Próxima Fecha de Partidos</strong>',
            icon: 'info',
            html: datos.partidos.length ? bloques : '<p>Aún no hay partidos programados.</p>',
            confirmButtonText: 'Cerrar',
            confirmButtonColor: '#2d6a4f',
        });
    });

    document.getElementById('btnUnirseTorneo').addEventListener('click', () => {
        Swal.fire({
            title: '¡Inscribe tu equipo!',
            text: '¿Quieres competir en el torneo FutPlay? Crea una cuenta o ingresa con tus credenciales para continuar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Crear Cuenta',
            cancelButtonText: 'Volver',
            confirmButtonColor: '#2d6a4f',
            cancelButtonColor: '#6c757d',
        }).then((resultado) => {
            if (resultado.isConfirmed) {
                window.location.href = rutas.registro || '/registro';
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    // Solo entra un JUGADOR/CLIENTE; los demás roles van a su propio panel
    const usuario = FutPlayAuth.protegerPagina('jugador');
    if (!usuario) return;

    const esc = FutPlayAuth.esc;
    const $ = id => document.getElementById(id);
    const vacio = (cols, msg) => `<tr><td colspan="${cols}" style="text-align:center; padding:20px; color:#888;">${msg}</td></tr>`;
    const guardarSesion = () => localStorage.setItem('usuarioSesion', JSON.stringify(usuario));

    $('nombre-usuario').textContent = usuario.nombre || 'Jugador';

    // ---- Tarifa del jugador (tope $10.000.000) ----
    const inputTarifa = $('tarifaJugador');
    if (inputTarifa && usuario.tarifa) inputTarifa.value = usuario.tarifa;
    $('form-tarifa-jugador')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const err = FutPlayAuth.errorPago('jugador', inputTarifa.value, 'La tarifa');
        if (err) return Swal.fire({ icon: 'warning', title: 'Tarifa no válida', text: err, confirmButtonColor: '#1b4332' });
        usuario.tarifa = Number(inputTarifa.value);
        guardarSesion();
        Swal.fire({ icon: 'success', title: 'Tarifa guardada', text: FutPlayAuth.formatoCOP(usuario.tarifa), confirmButtonColor: '#1b4332' });
    });

    // ---- Métricas ----
    const tarjetas = usuario.historialTarjetas || [];
    $('stat-partidos').textContent = usuario.partidos || 0;
    $('stat-goles').textContent = usuario.goles || 0;
    $('stat-amarillas').textContent = tarjetas.filter(t => /amarilla/i.test(t.tipo)).length;
    $('stat-rojas').textContent = tarjetas.filter(t => /roja/i.test(t.tipo)).length;
    $('stat-minutos').textContent = (usuario.minutos || 0) + ' min';
    $('stat-asistencias').textContent = usuario.asistencias || 0;

    // ---- Tablas ----
    const encuentros = usuario.encuentros || [];
    $('tabla-encuentros-body').innerHTML = encuentros.length ? encuentros.map(e => `
        <tr><td>${esc(e.fecha)}</td><td>${esc(e.rival)}</td><td>${esc(e.cancha)}</td><td>${esc(e.estado)}</td>
        <td><button class="btn-ver" onclick="verDetallePartido('${esc(e.rival)}','${esc(e.fecha)}','${esc(e.cancha)}')">Ver</button></td></tr>`).join('')
        : vacio(5, 'Aún no tienes encuentros programados.');

    $('tabla-equipos-body').innerHTML = (usuario.equipos || []).length ? usuario.equipos.map(e => `
        <tr><td>${esc(e.nombre)}</td><td>${esc(e.categoria || '-')}</td><td>${esc(e.posicion || '-')}</td><td>${esc(e.dorsal || '-')}</td><td>-</td></tr>`).join('')
        : vacio(5, 'Todavía no perteneces a ningún equipo. Inscríbete en un torneo para crear el tuyo.');

    $('tabla-tarjetas-body').innerHTML = tarjetas.length ? tarjetas.map(t => `
        <tr><td>${esc(t.fecha)}</td><td>${esc(t.torneo)}</td><td>${esc(t.tipo)}</td><td>${esc(t.motivo)}</td><td>${esc(t.estado)}</td></tr>`).join('')
        : vacio(5, 'Sin tarjetas ni sanciones. ¡Buen juego limpio!');

    // ---- Torneos disponibles (publicados por los organizadores) ----
    window.renderizarTorneosJugador = function () {
        const publicados = FutPlayAuth.datos.leer('torneos');
        const inscritos = FutPlayAuth.datos.leer('inscripciones').filter(i => i.correo === usuario.correo).map(i => i.torneoId);
        const todas = FutPlayAuth.datos.leer('inscripciones');
        const ocupados = t => todas.filter(i => i.torneoId === t.id).length;
        $('tabla-torneos-body').innerHTML = publicados.length ? publicados.map(t => `
            <tr>
                <td><strong>${esc(t.nombre)}</strong></td><td>${esc(t.sede)}</td><td>${esc(t.fecha)}</td>
                <td>${ocupados(t)} / ${esc(t.cupo)}</td>
                <td>${inscritos.includes(t.id)
                    ? '<span style="color:#15803d;font-weight:bold;">Inscrito ✔</span>'
                    : ocupados(t) >= Number(t.cupo)
                        ? '<span style="color:#b91c1c;font-weight:bold;">Cupos llenos</span>'
                        : `<button class="btn-ver" onclick="inscribirEquipo(${t.id})">Inscribir mi equipo</button>`}</td>
            </tr>`).join('')
            : vacio(5, 'Aún no hay torneos publicados. Vuelve pronto.');
    };
    renderizarTorneosJugador();

    window.inscribirEquipo = async function (torneoId) {
        const torneo = FutPlayAuth.datos.leer('torneos').find(t => t.id === torneoId);
        if (!torneo) return;
        const yaInscritos = FutPlayAuth.datos.leer('inscripciones').filter(i => i.torneoId === torneoId).length;
        if (yaInscritos >= Number(torneo.cupo)) {
            return Swal.fire({ icon: 'info', title: 'Cupos llenos', text: `${torneo.nombre} ya completó sus ${torneo.cupo} equipos.`, confirmButtonColor: '#1b4332' });
        }
        const { value: equipo } = await Swal.fire({
            title: `Inscribirse en ${torneo.nombre}`,
            input: 'text', inputLabel: 'Nombre de tu equipo', inputPlaceholder: 'Ej. Halcones FC',
            showCancelButton: true, confirmButtonText: 'Inscribir', cancelButtonText: 'Cancelar',
            confirmButtonColor: '#1b4332',
            inputValidator: v => (!v || !v.trim()) ? 'Escribe el nombre del equipo' : null
        });
        if (!equipo) return;

        const insc = FutPlayAuth.datos.leer('inscripciones');
        insc.push({ torneoId, torneo: torneo.nombre, equipo: equipo.trim(), jugador: usuario.nombre,
                    correo: usuario.correo, fecha: new Date().toLocaleDateString('es-CO') });
        FutPlayAuth.datos.guardar('inscripciones', insc);

        usuario.equipos = usuario.equipos || [];
        usuario.equipos.push({ nombre: equipo.trim(), categoria: torneo.nombre });
        guardarSesion();
        Swal.fire({ icon: 'success', title: '¡Inscripción enviada!', text: 'El organizador ya ve tu equipo.', confirmButtonColor: '#1b4332' })
            .then(() => location.reload());
    };

    // ---- Cerrar sesión (botón superior) ----
    $('btn-cerrar-sesion-top')?.addEventListener('click', confirmarCierreSesion);
});

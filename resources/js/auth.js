/* ===========================================================
 FutPlay - Módulo compartido de los paneles (dashboards)
 La sesión REAL la maneja PHP (controlador). PHP deja los datos
 del usuario en window.FUTPLAY_SESION y aquí se copian a
 localStorage solo para que los paneles sigan funcionando.
 Se carga ANTES que cualquier otro script del panel.
 ============================================================ */
(function () {
    // Rutas que Laravel deja en window.FUTPLAY_RUTAS (ver las vistas Blade)
    const RUTAS = Object.assign({ login: '/login', panel: '/panel', salir: '/salir' }, window.FUTPLAY_RUTAS || {});

    const KEY_SESION = 'usuarioSesion';   // datos del usuario activo (sin contraseña)

    const leer = (k, def) => { try { return JSON.parse(localStorage.getItem(k)) ?? def; } catch { return def; } };
    const normalizarCorreo = c => String(c || '').trim().toLowerCase();

    // ---------- Sesión que viene de PHP ----------
    const base = window.FUTPLAY_SESION || null;
    const actual = leer(KEY_SESION, null);
    if (base && (!actual || normalizarCorreo(actual.correo) !== normalizarCorreo(base.correo))) {
        const vacio = { partidos: 0, goles: 0, equipos: [], torneos: [], historialTarjetas: [], encuentros: [] };
        const guardado = leer('perfil:' + normalizarCorreo(base.correo), {});
        localStorage.setItem(KEY_SESION, JSON.stringify(Object.assign({}, vacio, guardado, base)));
    }

    // ---------- Roles ----------
    // Convierte cualquier valor ("Árbitro / Juez", "arbitro"...) al código canónico
    function codigoRol(u) {
        const r = String((u && (u.rolCodigo || u.rol)) || '').toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        if (r.includes('organizador')) return 'organizador';
        if (r.includes('entrenador'))  return 'entrenador';
        if (r.includes('arbitro'))     return 'arbitro';
        if (r.includes('jugador') || r.includes('cliente')) return 'jugador';
        return null;
    }

    const sesionActual = () => leer(KEY_SESION, null);

    // Protege un panel: sin sesión -> login; con otro rol -> SU panel.
    function protegerPagina(rolRequerido) {
        const s = sesionActual();
        if (!s || !codigoRol(s)) { window.location.replace(RUTAS.login); return null; }
        if (codigoRol(s) !== rolRequerido) { window.location.replace(RUTAS.panel); return null; }
        return s;
    }

    // Los paneles guardan datos (torneos, postulaciones...) en la sesión; al salir
    // se guardan en el perfil del usuario y se pide a PHP cerrar la sesión.
    function cerrarSesion() {
        const s = sesionActual();
        if (s) localStorage.setItem('perfil:' + normalizarCorreo(s.correo), JSON.stringify(s));
        localStorage.removeItem(KEY_SESION);
        // Laravel cierra la sesión por POST con token CSRF
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = RUTAS.salir;
    const token = document.createElement('input');
    token.type = 'hidden';
    token.name = '_token';
    token.value = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    form.appendChild(token);
    document.body.appendChild(form);
    form.submit();
    }

    // Escapa HTML para mostrar texto de usuarios sin riesgo de inyección (XSS)
    const esc = t => String(t ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // Datos compartidos entre roles (torneos publicados, convocatorias, inscripciones)
    const datos = {
        leer: (clave) => leer('futplay:' + clave, []),
        guardar: (clave, valor) => localStorage.setItem('futplay:' + clave, JSON.stringify(valor))
    };

    // ---------- Reglas de negocio compartidas ----------
    // Tope de cobro por rol (COP). El árbitro NO tiene sueldo fijo: se le paga por partido dirigido.
    const LIMITES_PAGO = { entrenador: 2300000, organizador: 12000000, jugador: 10000000 };
    const CUPO_MAX_EQUIPOS = 16;   // máximo de equipos por torneo (y siempre en número par)
    const formatoCOP = n => '$' + Number(n).toLocaleString('es-CO') + ' COP';

    // Devuelve un texto de error, o '' si el valor es válido
    function errorPago(rol, valor, etiqueta) {
        const n = Number(valor);
        const nombre = etiqueta || 'El valor';
        if (valor === '' || valor === null || valor === undefined || !Number.isFinite(n)) return nombre + ' es obligatorio.';
        if (!Number.isInteger(n)) return nombre + ' debe ser un número entero en pesos.';
        if (n <= 0) return nombre + ' debe ser mayor a $0.';
        const tope = LIMITES_PAGO[rol];
        if (tope && n > tope) return nombre + ' no puede superar ' + formatoCOP(tope) + '.';
        return '';
    }

    function errorCupo(valor) {
        const n = Number(valor);
        if (!Number.isInteger(n)) return 'El cupo debe ser un número entero.';
        if (n < 2) return 'El cupo mínimo es de 2 equipos.';
        if (n > CUPO_MAX_EQUIPOS) return 'El cupo máximo es de ' + CUPO_MAX_EQUIPOS + ' equipos.';
        if (n % 2 !== 0) return 'El cupo debe ser un número par (2, 4, 6 ... ' + CUPO_MAX_EQUIPOS + ').';
        return '';
    }

    window.FutPlayAuth = {
        LIMITES_PAGO, CUPO_MAX_EQUIPOS, formatoCOP, errorPago, errorCupo,
        esc, datos, codigoRol, normalizarCorreo,
        sesionActual, protegerPagina, cerrarSesion
    };
})();

import '../componentes/bloqueoEntradas.js';

const base = document.body.dataset.api;
const claves = { token: 'futplay_token', usuario: 'futplay_usuario' };
const estado = {
    token: localStorage.getItem(claves.token),
    usuario: JSON.parse(localStorage.getItem(claves.usuario) || 'null'),
};

const $ = (id) => document.getElementById(id);
const escapar = (texto) => String(texto ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const pesos = (valor) => '$' + Number(valor).toLocaleString('es-CO');
const fecha = (iso) => (iso ? iso.split('-').reverse().join('/') : 'No definida');

async function api(ruta, opciones = {}) {
    const cabeceras = { Accept: 'application/json' };

    if (opciones.cuerpo) {
        cabeceras['Content-Type'] = 'application/json';
    }

    if (estado.token) {
        cabeceras.Authorization = 'Bearer ' + estado.token;
    }

    try {
        const respuesta = await fetch(base + ruta, {
            method: opciones.metodo || 'GET',
            headers: cabeceras,
            body: opciones.cuerpo ? JSON.stringify(opciones.cuerpo) : undefined,
        });

        if (respuesta.status === 401 && estado.token && !opciones.sinCierre) {
            cerrarSesionLocal();
        }

        const datos = respuesta.status === 204 ? null : await respuesta.json().catch(() => ({}));

        return { ok: respuesta.ok, estado: respuesta.status, datos };
    } catch (error) {
        return { ok: false, estado: 0, datos: { mensaje: 'No hay conexión con el servidor.' } };
    }
}

function textoError(datos) {
    if (datos && datos.errors) {
        return Object.values(datos.errors).flat().join(' ');
    }

    return (datos && (datos.mensaje || datos.message)) || 'Ocurrió un error inesperado.';
}

let temporizador;

function aviso(texto, tipo = 'ok') {
    const caja = $('movil-aviso');
    caja.textContent = texto;
    caja.className = 'movil-aviso movil-aviso-' + tipo;
    caja.hidden = false;
    clearTimeout(temporizador);
    temporizador = setTimeout(() => {
        caja.hidden = true;
    }, 5000);
}

function mostrarVista(nombre) {
    document.querySelectorAll('.movil-vista').forEach((vista) => vista.classList.toggle('activa', vista.id === 'vista-' + nombre));
    document.querySelectorAll('.movil-nav-boton').forEach((boton) => boton.classList.toggle('activo', boton.dataset.vista === nombre));
}

function llenarSelect(select, elementos) {
    elementos.forEach((elemento) => {
        const opcion = document.createElement('option');
        opcion.value = elemento.id;
        opcion.textContent = elemento.nombre;
        select.appendChild(opcion);
    });
}

async function cargarCatalogos() {
    const [localidades, categorias] = await Promise.all([api('/localidades'), api('/categorias')]);

    if (localidades.ok) {
        llenarSelect($('filtro-localidad'), localidades.datos);
        llenarSelect($('t-localidad'), localidades.datos);
    }

    if (categorias.ok) {
        llenarSelect($('filtro-categoria'), categorias.datos);
        llenarSelect($('t-categoria'), categorias.datos);
    }
}

function tarjetaTorneo(torneo, conBorrar = false) {
    return `
        <article class="movil-tarjeta">
            <h3>${escapar(torneo.nombre)}</h3>
            <p>${escapar(torneo.categoria.nombre)} · ${escapar(torneo.localidad.nombre)}</p>
            <p>Cancha: ${escapar(torneo.cancha)}</p>
            <p>Inicio: ${fecha(torneo.fecha_inicio)} · Cupos: ${torneo.inscritos}/${torneo.cupos_maximos}</p>
            <p class="movil-premio">Premio: ${pesos(torneo.premio)}</p>
            <div class="movil-acciones">
                <button type="button" class="movil-boton-chico" data-detalle="${torneo.id}">Ver detalle</button>
                ${conBorrar ? `<button type="button" class="movil-boton-chico movil-boton-peligro" data-eliminar="${torneo.id}">Eliminar</button>` : ''}
            </div>
        </article>`;
}

async function cargarTorneos() {
    const parametros = new URLSearchParams();

    if ($('filtro-buscar').value.trim()) parametros.set('buscar', $('filtro-buscar').value.trim());
    if ($('filtro-localidad').value) parametros.set('localidad', $('filtro-localidad').value);
    if ($('filtro-categoria').value) parametros.set('categoria', $('filtro-categoria').value);

    const resultado = await api('/torneos?' + parametros.toString());
    const lista = $('lista-torneos');

    if (!resultado.ok) {
        lista.innerHTML = '<p class="movil-vacio">No se pudieron cargar los torneos.</p>';
        return;
    }

    lista.innerHTML = resultado.datos.data.length
        ? resultado.datos.data.map((torneo) => tarjetaTorneo(torneo)).join('')
        : '<p class="movil-vacio">No hay torneos activos con esos filtros.</p>';
}

async function cargarPosiciones() {
    const resultado = await api('/posiciones');
    const lista = $('lista-posiciones');

    if (!resultado.ok || !resultado.datos.data.length) {
        lista.innerHTML = '<p class="movil-vacio">Aún no hay resultados registrados.</p>';
        return;
    }

    lista.innerHTML = resultado.datos.data.map((fila, indice) => `
        <article class="movil-tarjeta movil-fila-posicion">
            <span class="movil-puesto">${indice + 1}</span>
            <div>
                <h3>${escapar(fila.equipo)}</h3>
                <p>${escapar(fila.torneo)} · PJ ${fila.pj} · PG ${fila.pg}</p>
            </div>
            <strong>${fila.pts} pts</strong>
        </article>`).join('');
}

async function cargarMisTorneos() {
    const lista = $('lista-mis-torneos');
    const resultado = await api('/mis-torneos');

    if (!resultado.ok) {
        lista.innerHTML = '';
        return;
    }

    lista.innerHTML = resultado.datos.data.length
        ? resultado.datos.data.map((torneo) => tarjetaTorneo(torneo, true)).join('')
        : '<p class="movil-vacio">Aún no has publicado torneos.</p>';
}

async function verDetalle(id) {
    const resultado = await api('/torneos/' + id);

    if (!resultado.ok) {
        aviso(textoError(resultado.datos), 'error');
        return;
    }

    const torneo = resultado.datos;

    $('detalle-contenido').innerHTML = `
        <h3>${escapar(torneo.nombre)}</h3>
        <p><strong>Categoría:</strong> ${escapar(torneo.categoria.nombre)}</p>
        <p><strong>Localidad:</strong> ${escapar(torneo.localidad.nombre)}</p>
        <p><strong>Cancha:</strong> ${escapar(torneo.cancha)}</p>
        <p><strong>Inicio:</strong> ${fecha(torneo.fecha_inicio)}</p>
        <p><strong>Fin:</strong> ${fecha(torneo.fecha_fin)}</p>
        <p><strong>Cupos:</strong> ${torneo.inscritos} de ${torneo.cupos_maximos}</p>
        <p><strong>Premio:</strong> ${pesos(torneo.premio)}</p>
        <p><strong>Estado:</strong> ${escapar(torneo.estado)}</p>`;
    $('detalle-torneo').showModal();
}

function pintarCuenta() {
    const conSesion = Boolean(estado.token && estado.usuario);

    $('form-login-movil').hidden = conSesion;
    $('cuenta-sesion').hidden = !conSesion;
    $('bloque-organizador').hidden = !(conSesion && estado.usuario.rol === 'organizador');

    if (conSesion) {
        $('cuenta-nombre').textContent = estado.usuario.nombre;
        $('cuenta-rol').textContent = estado.usuario.rol;

        if (estado.usuario.rol === 'organizador') {
            cargarMisTorneos();
        }
    }
}

function cerrarSesionLocal() {
    estado.token = null;
    estado.usuario = null;
    localStorage.removeItem(claves.token);
    localStorage.removeItem(claves.usuario);
    pintarCuenta();
}

async function iniciarSesion(evento) {
    evento.preventDefault();

    const correo = $('movil-correo').value.trim();
    const contrasena = $('movil-clave').value;

    if (!correo || !contrasena) {
        aviso('Escribe tu correo y tu contraseña.', 'error');
        return;
    }

    const resultado = await api('/login', { metodo: 'POST', cuerpo: { correo, contrasena }, sinCierre: true });

    if (!resultado.ok) {
        aviso(textoError(resultado.datos), 'error');
        return;
    }

    estado.token = resultado.datos.token;
    estado.usuario = resultado.datos.usuario;
    localStorage.setItem(claves.token, estado.token);
    localStorage.setItem(claves.usuario, JSON.stringify(estado.usuario));
    $('movil-clave').value = '';
    pintarCuenta();
    aviso('Sesión iniciada.');
}

async function cerrarSesion() {
    await api('/logout', { metodo: 'POST', sinCierre: true });
    cerrarSesionLocal();
    aviso('Sesión cerrada.');
}

async function crearTorneo(evento) {
    evento.preventDefault();

    const cuerpo = {
        nombre: $('t-nombre').value.trim(),
        cancha: $('t-cancha').value.trim(),
        id_localidad: Number($('t-localidad').value) || null,
        id_categoria: Number($('t-categoria').value) || null,
        cupos_maximos: Number($('t-cupos').value) || null,
        fecha_inicio: $('t-inicio').value || null,
        fecha_fin: $('t-fin').value || null,
        premio: $('t-premio').value === '' ? null : Number($('t-premio').value),
    };

    const resultado = await api('/torneos', { metodo: 'POST', cuerpo });

    if (!resultado.ok) {
        aviso(textoError(resultado.datos), 'error');
        return;
    }

    $('form-torneo-movil').reset();
    aviso('¡Torneo publicado con éxito!');
    cargarMisTorneos();
    cargarTorneos();
}

async function eliminarTorneo(id) {
    if (!window.confirm('¿Eliminar este torneo? Esta acción no se puede deshacer.')) {
        return;
    }

    const resultado = await api('/torneos/' + id, { metodo: 'DELETE' });

    if (!resultado.ok) {
        aviso(textoError(resultado.datos), 'error');
        return;
    }

    aviso('El torneo fue eliminado.');
    cargarMisTorneos();
    cargarTorneos();
}

document.querySelectorAll('.movil-nav-boton').forEach((boton) => {
    boton.addEventListener('click', () => mostrarVista(boton.dataset.vista));
});

document.addEventListener('click', (evento) => {
    const detalle = evento.target.closest('[data-detalle]');
    const eliminar = evento.target.closest('[data-eliminar]');

    if (detalle) verDetalle(detalle.dataset.detalle);
    if (eliminar) eliminarTorneo(eliminar.dataset.eliminar);
});

$('filtros-torneos').addEventListener('submit', (evento) => evento.preventDefault());
$('filtro-buscar').addEventListener('input', cargarTorneos);
$('filtro-localidad').addEventListener('change', cargarTorneos);
$('filtro-categoria').addEventListener('change', cargarTorneos);
$('form-login-movil').addEventListener('submit', iniciarSesion);
$('btn-salir-movil').addEventListener('click', cerrarSesion);
$('form-torneo-movil').addEventListener('submit', crearTorneo);
$('cerrar-detalle').addEventListener('click', () => $('detalle-torneo').close());

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register(document.body.dataset.sw, { scope: document.body.dataset.scope }).catch(() => {});
}

cargarCatalogos().then(cargarTorneos);
cargarPosiciones();
pintarCuenta();

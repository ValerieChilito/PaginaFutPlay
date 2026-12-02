const secciones = Array.from(document.querySelectorAll('.seccion-panel'));
const enlaces = Array.from(document.querySelectorAll('[data-seccion-destino]'));

function mostrar(id) {
    const destino = document.getElementById('seccion-' + id);

    if (!destino) {
        return false;
    }

    secciones.forEach((seccion) => seccion.classList.toggle('activa', seccion === destino));
    enlaces.forEach((enlace) => {
        const activo = enlace.dataset.seccionDestino === id;
        enlace.classList.toggle('activo', activo);
        enlace.classList.toggle('active', activo);
    });

    return true;
}

enlaces.forEach((enlace) => {
    enlace.addEventListener('click', (evento) => {
        evento.preventDefault();
        const id = enlace.dataset.seccionDestino;
        mostrar(id);
        history.replaceState(null, '', '#' + id);
        document.querySelectorAll('.dashboard-content .alerta-ok, .dashboard-content .alerta-error, .content-main .alerta-ok, .content-main .alerta-error, #errores-cliente').forEach((aviso) => aviso.remove());
    });
});

const inicial = document.body.dataset.seccionInicial || location.hash.replace('#', '');

if (!mostrar(inicial) && enlaces.length) {
    mostrar(enlaces[0].dataset.seccionDestino);
}

document.querySelectorAll('[data-cerrar-sesion]').forEach((boton) => {
    boton.addEventListener('click', () => {
        Swal.fire({
            title: '¿Cerrar sesión?',
            text: boton.dataset.texto || 'Saldrás de tu panel.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#e76f51',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, salir',
            cancelButtonText: 'Cancelar',
        }).then((resultado) => {
            if (resultado.isConfirmed) {
                document.getElementById('form-salir').submit();
            }
        });
    });
});

document.querySelectorAll('form[data-confirmar]').forEach((formulario) => {
    formulario.addEventListener('submit', (evento) => {
        if (formulario.dataset.confirmado) {
            return;
        }

        evento.preventDefault();

        Swal.fire({
            title: 'Confirma la acción',
            text: formulario.dataset.confirmar,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e76f51',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar',
        }).then((resultado) => {
            if (resultado.isConfirmed) {
                formulario.dataset.confirmado = '1';
                formulario.submit();
            }
        });
    });
});

document.querySelectorAll('[data-autoenviar]').forEach((campo) => {
    campo.addEventListener('change', () => campo.form.submit());
});

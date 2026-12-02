const escapar = (texto) => String(texto ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

document.querySelectorAll('[data-detalle-partido]').forEach((boton) => {
    boton.addEventListener('click', () => {
        Swal.fire({
            title: '<strong>Detalle del Partido</strong>',
            icon: 'info',
            html: `
                <div class="detalle-partido">
                    <p><i class="fa-solid fa-shield-halved"></i> <strong>Rival:</strong> ${escapar(boton.dataset.rival)}</p>
                    <p><i class="fa-regular fa-calendar"></i> <strong>Fecha:</strong> ${escapar(boton.dataset.fecha)}</p>
                    <p><i class="fa-solid fa-location-dot"></i> <strong>Cancha:</strong> ${escapar(boton.dataset.cancha)}</p>
                </div>
            `,
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#1b4332',
        });
    });
});

document.querySelectorAll('.form-inscribir').forEach((formulario) => {
    formulario.addEventListener('submit', (evento) => {
        const nombre = formulario.elements.nombre_equipo.value.trim();

        if (nombre.length < 3 || !/^[\p{L}\p{N}]+(?:\s[\p{L}\p{N}]+)*$/u.test(nombre)) {
            evento.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Nombre de equipo no válido',
                text: 'Usa mínimo 3 caracteres, solo letras, números y espacios.',
                confirmButtonColor: '#1b4332',
            });
        }
    });
});

const rol = document.getElementById('rol');
const campo = document.getElementById('campo-codigo-admin');

function actualizar() {
    const esAdmin = rol.value === 'administrador';
    campo.classList.toggle('campo-oculto', !esAdmin);
    if (!esAdmin) {
        campo.querySelector('input').value = '';
    }
}

rol.addEventListener('change', actualizar);
actualizar();

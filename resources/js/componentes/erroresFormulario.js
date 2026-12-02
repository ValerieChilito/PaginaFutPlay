export function mostrarErrores(formulario, errores) {
    let caja = document.getElementById('errores-cliente');

    if (!caja) {
        caja = document.createElement('div');
        caja.id = 'errores-cliente';
        caja.className = 'alerta-error';
        formulario.parentNode.insertBefore(caja, formulario);
    }

    document.querySelectorAll('.alerta-error:not(#errores-cliente), .alerta-ok').forEach((elemento) => elemento.remove());
    caja.innerHTML = '';

    const lista = document.createElement('ul');
    errores.forEach((texto) => {
        const item = document.createElement('li');
        item.textContent = texto;
        lista.appendChild(item);
    });
    caja.appendChild(lista);
    caja.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

export function formatoCOP(valor) {
    return '$' + Number(valor).toLocaleString('es-CO');
}

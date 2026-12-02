import { formatoCOP, mostrarErrores } from './erroresFormulario.js';

export function errorRango(campo) {
    const etiqueta = campo.dataset.etiqueta || 'El valor';
    const minimo = Number(campo.dataset.minValor);
    const maximo = Number(campo.dataset.maxValor);
    const texto = campo.value.trim();

    if (texto === '') {
        return etiqueta + ' es obligatorio.';
    }
    if (!/^-?\d+$/.test(texto)) {
        return etiqueta + ' debe ser un número entero en pesos.';
    }

    const numero = Number(texto);

    if (numero < 0) {
        return etiqueta + ' no puede ser negativo.';
    }
    if (numero < minimo || numero > maximo) {
        return etiqueta + ' debe estar entre ' + formatoCOP(minimo) + ' y ' + formatoCOP(maximo) + '.';
    }

    return '';
}

export function activarRangos(formulario, erroresExtra = () => []) {
    formulario.addEventListener('submit', (evento) => {
        const errores = Array.from(formulario.querySelectorAll('[data-rango]'))
            .map(errorRango)
            .filter(Boolean)
            .concat(erroresExtra(formulario));

        if (errores.length) {
            evento.preventDefault();
            mostrarErrores(formulario, errores);
        }
    });
}

import { activarRangos } from '../componentes/validarRangos.js';

const limitesFecha = (formulario) => ({ minimo: formulario.dataset.fechaMin, maximo: formulario.dataset.fechaMax });

const erroresTorneo = (formulario) => {
    const { minimo, maximo } = limitesFecha(formulario);
    const errores = [];
    const nombre = formulario.elements.nombre.value.trim();
    const inicio = formulario.elements.fecha_inicio.value;
    const fin = formulario.elements.fecha_fin.value;
    const cupos = Number(formulario.elements.cupos_maximos.value);

    if (nombre.length < 3) errores.push('El nombre del torneo debe tener mínimo 3 caracteres.');
    if (formulario.elements.cancha.value.trim().length < 3) errores.push('Escribe el nombre de la cancha.');
    if (!formulario.elements.id_localidad.value) errores.push('Selecciona una localidad.');
    if (!formulario.elements.id_categoria.value) errores.push('Selecciona una categoría.');

    if (!Number.isInteger(cupos) || cupos < Number(formulario.dataset.cupoMin) || cupos > Number(formulario.dataset.cupoMax) || cupos % 2 !== 0) {
        errores.push('Los cupos deben ser un número par entre ' + formulario.dataset.cupoMin + ' y ' + formulario.dataset.cupoMax + '.');
    }

    if (!inicio) {
        errores.push('Selecciona la fecha de inicio.');
    } else if (inicio < minimo || inicio > maximo) {
        errores.push('La fecha de inicio debe estar entre 2026 y 2027.');
    }

    if (fin && (fin > maximo || fin < minimo)) errores.push('La fecha de fin debe estar entre 2026 y 2027.');
    if (fin && inicio && fin < inicio) errores.push('La fecha de fin no puede ser anterior a la fecha de inicio.');

    return errores;
};

const formularioTorneo = document.getElementById('form-crear-torneo');

if (formularioTorneo) {
    const inicio = formularioTorneo.elements.fecha_inicio;
    const fin = formularioTorneo.elements.fecha_fin;

    inicio.addEventListener('change', () => {
        fin.min = inicio.value || formularioTorneo.dataset.fechaMin;
    });

    activarRangos(formularioTorneo, erroresTorneo);
}

const formularioArbitro = document.getElementById('form-solicitar-arbitro');

if (formularioArbitro) {
    activarRangos(formularioArbitro, (formulario) => (formulario.elements.fecha_partido.value ? [] : ['Selecciona la fecha del partido.']));
}

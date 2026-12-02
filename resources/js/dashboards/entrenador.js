import { activarRangos } from '../componentes/validarRangos.js';

const formularioSueldo = document.getElementById('form-sueldo-entrenador');

if (formularioSueldo) {
    activarRangos(formularioSueldo);
}

const filtro = document.getElementById('filtroEdadPlan');
const planes = document.querySelectorAll('.plan-ejercicios');

function mostrarPlan() {
    planes.forEach((plan) => plan.classList.toggle('activo', plan.dataset.plan === filtro.value));
}

if (filtro) {
    filtro.addEventListener('change', mostrarPlan);
    mostrarPlan();
}

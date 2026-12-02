import { activarRangos } from '../componentes/validarRangos.js';

const formulario = document.getElementById('form-perfil-arbitral');

if (formulario) {
    activarRangos(formulario, (f) => {
        const experiencia = Number(f.elements.experiencia.value);
        return f.elements.experiencia.value === '' || experiencia < 0 || experiencia > 60
            ? ['Los años de experiencia deben estar entre 0 y 60.']
            : [];
    });
}

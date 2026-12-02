import { mostrarErrores } from '../componentes/erroresFormulario.js';

const DOMINIOS = ['gmail.com', 'hotmail.com', 'hotmail.es', 'outlook.com', 'outlook.es', 'live.com', 'msn.com',
    'yahoo.com', 'yahoo.es', 'yahoo.com.co', 'icloud.com', 'proton.me', 'protonmail.com', 'misena.edu.co', 'sena.edu.co'];
const SOLO_LETRAS = /^[\p{L}]+(?:\s[\p{L}]+)*$/u;
const valor = (formulario, nombre) => (formulario.elements[nombre] ? formulario.elements[nombre].value : '');
const correoValido = (correo) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo);

const reglas = {
    'form-login': (f) => {
        if (valor(f, 'correo').trim() === '' || valor(f, 'contrasena') === '') {
            return ['Escribe tu correo y tu contraseña.'];
        }
        return [];
    },

    'form-recuperar': (f) => {
        const correo = valor(f, 'correo').trim();
        if (correo === '') return ['Escribe tu correo de registro para enviar el enlace.'];
        if (!correoValido(correo)) return ['El correo no es válido. Revisa los puntos y el @.'];
        return [];
    },

    'form-registro': (f) => {
        const documento = valor(f, 'num_documento').trim();
        const primerNombre = valor(f, 'primer_nombre').trim();
        const primerApellido = valor(f, 'primer_apellido').trim();
        const correo = valor(f, 'correo').trim();
        const telefono = valor(f, 'telefono').trim();
        const clave = valor(f, 'password');
        const errores = [];

        if (!valor(f, 'tipo_documento') || !documento || !primerNombre || !primerApellido || !correo || !telefono || !clave || !valor(f, 'rol')) {
            return ['Completa todos los campos obligatorios.'];
        }

        if (!/^[0-9]{10,20}$/.test(documento)) errores.push('El número de documento debe tener mínimo 10 dígitos y solo números.');
        if (!SOLO_LETRAS.test(primerNombre) || !SOLO_LETRAS.test(primerApellido)) errores.push('Los nombres y apellidos solo pueden contener letras.');
        ['segundo_nombre', 'segundo_apellido'].forEach((campo) => {
            const texto = valor(f, campo).trim();
            if (texto && !SOLO_LETRAS.test(texto)) errores.push('El segundo nombre y el segundo apellido solo pueden contener letras.');
        });

        if (!correoValido(correo)) {
            errores.push('El correo no es válido (ej. nombre@gmail.com).');
        } else if (!DOMINIOS.includes(correo.split('@').pop().toLowerCase())) {
            errores.push('Solo se aceptan correos de: gmail, hotmail, outlook, yahoo, live, msn, icloud, proton o SENA.');
        }

        if (!/^[0-9]{10,15}$/.test(telefono)) errores.push('El teléfono debe tener mínimo 10 dígitos y solo números.');

        const faltas = [];
        if (clave.length < 8) faltas.push('mínimo 8 caracteres');
        if (!/[A-Z]/.test(clave)) faltas.push('una mayúscula');
        if (!/[a-z]/.test(clave)) faltas.push('una minúscula');
        if (!/[0-9]/.test(clave)) faltas.push('un número');
        if (!/[^a-zA-Z0-9]/.test(clave)) faltas.push('un símbolo');
        if (faltas.length) errores.push('La contraseña es débil. Le falta: ' + faltas.join(', ') + '.');
        if (clave !== valor(f, 'confirmar')) errores.push('Las contraseñas no coinciden.');

        if (valor(f, 'rol') === 'administrador' && valor(f, 'codigo_admin').trim() === '') {
            errores.push('Escribe el código de autorización de administrador.');
        }

        return errores;
    },
};

Object.keys(reglas).forEach((id) => {
    const formulario = document.getElementById(id);
    if (!formulario) return;

    formulario.addEventListener('submit', (evento) => {
        const errores = reglas[id](formulario);
        if (errores.length) {
            evento.preventDefault();
            mostrarErrores(formulario, errores);
        }
    });
});

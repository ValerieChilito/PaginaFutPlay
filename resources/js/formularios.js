// Validación del lado del cliente para login, registro y recuperar contraseña.
// Es una ayuda para el usuario: las MISMAS reglas se vuelven a validar en el backend (ControladorUsuario).
// Usa las clases .alerta-error de alertas.css, por eso no cambia el diseño.
(function () {
    const DOMINIOS = ['gmail.com', 'hotmail.com', 'hotmail.es', 'outlook.com', 'outlook.es', 'live.com', 'msn.com',
        'yahoo.com', 'yahoo.es', 'yahoo.com.co', 'icloud.com', 'proton.me', 'protonmail.com', 'misena.edu.co', 'sena.edu.co'];
    const LETRAS = 'a-zA-ZáéíóúüÁÉÍÓÚÜñÑ';
    const valor = (form, nombre) => (form.elements[nombre] ? form.elements[nombre].value : '');
    const correoValido = c => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(c);

    const reglas = {
        'form-login': function (f) {
            if (valor(f, 'correo').trim() === '' || valor(f, 'contrasena') === '') return ['Escribe tu correo y tu contraseña.'];
            return [];
        },

        'form-recuperar': function (f) {
            const c = valor(f, 'correo').trim();
            if (c === '') return ['Escribe tu correo de registro para enviar el enlace.'];
            if (!correoValido(c)) return ['El correo no es válido. Revisa los puntos y el @.'];
            return [];
        },

        'form-registro': function (f) {
            const tipoDocumento = valor(f, 'tipo_documento').trim();
            const documento = valor(f, 'num_documento').trim();
            const primerNombre = valor(f, 'primer_nombre').trim();
            const primerApellido = valor(f, 'primer_apellido').trim();
            const correo = valor(f, 'correo').trim();
            const telefono = valor(f, 'telefono').trim();
            const pass = valor(f, 'password');
            const confirmar = valor(f, 'confirmar');
            const rol = valor(f, 'rol');
            const errores = [];

            if (!tipoDocumento || !documento || !primerNombre || !primerApellido || !correo || !telefono || !pass || !rol) {
                return ['Completa todos los campos obligatorios.'];
            }
            if (!/^[\p{L}\s]+$/u.test(primerNombre) || !/^[\p{L}\s]+$/u.test(primerApellido)) {
                errores.push('Los nombres y apellidos solo pueden contener letras.');
            }
            if (valor(f, 'segundo_nombre').trim() && !/^[\p{L}\s]+$/u.test(valor(f, 'segundo_nombre').trim())) errores.push('El segundo nombre solo puede contener letras.');
            if (valor(f, 'segundo_apellido').trim() && !/^[\p{L}\s]+$/u.test(valor(f, 'segundo_apellido').trim())) errores.push('El segundo apellido solo puede contener letras.');
            if (!correoValido(correo)) errores.push('El correo no es válido (ej. nombre@gmail.com).');
            else if (!DOMINIOS.includes(correo.split('@').pop().toLowerCase())) {
                errores.push('Solo se aceptan correos de: gmail, hotmail, outlook, yahoo, live, msn, icloud, proton o SENA.');
            }
            if (!/^[0-9]{10,15}$/.test(telefono)) errores.push('El teléfono debe tener entre 10 y 15 dígitos (solo números).');
            const faltas = [];
            if (pass.length < 8) faltas.push('mínimo 8 caracteres');
            if (!/[A-Z]/.test(pass)) faltas.push('una mayúscula');
            if (!/[a-z]/.test(pass)) faltas.push('una minúscula');
            if (!/[0-9]/.test(pass)) faltas.push('un número');
            if (!/[^a-zA-Z0-9]/.test(pass)) faltas.push('un símbolo');
            if (faltas.length) errores.push('La contraseña es débil. Le falta: ' + faltas.join(', ') + '.');
            if (pass !== confirmar) errores.push('Las contraseñas no coinciden.');
            return errores;
        }
    };

    function mostrar(form, errores) {
        let caja = document.getElementById('errores-cliente');
        if (!caja) {
            caja = document.createElement('div');
            caja.id = 'errores-cliente';
            caja.className = 'alerta-error';
            form.parentNode.insertBefore(caja, form);
        }
        // Se quita el aviso del servidor (si lo había) para no mostrar dos cuadros
        document.querySelectorAll('.alerta-error:not(#errores-cliente), .alerta-ok').forEach(e => e.remove());
        caja.innerHTML = '';
        const ul = document.createElement('ul');
        errores.forEach(texto => {
            const li = document.createElement('li');
            li.textContent = texto;
            ul.appendChild(li);
        });
        caja.appendChild(ul);
    }

    Object.keys(reglas).forEach(function (id) {
        const form = document.getElementById(id);
        if (!form) return;
        form.addEventListener('submit', function (e) {
            const errores = reglas[id](form);
            if (errores.length) {
                e.preventDefault();
                mostrar(form, errores);
            }
        });
    });
})();

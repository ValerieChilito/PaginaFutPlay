const reglas = [
    { atributo: 'data-solo-letras', prohibido: /[^\p{L}\s]/gu },
    { atributo: 'data-solo-numeros', prohibido: /\D/g },
];

reglas.forEach(({ atributo, prohibido }) => {
    document.querySelectorAll('[' + atributo + ']').forEach((campo) => {
        const prueba = new RegExp(prohibido.source, prohibido.flags.replace('g', ''));

        campo.addEventListener('beforeinput', (evento) => {
            if (evento.data && prueba.test(evento.data)) {
                evento.preventDefault();
            }
        });

        campo.addEventListener('keydown', (evento) => {
            if (atributo === 'data-solo-numeros' && ['e', 'E', '+', '-', '.', ','].includes(evento.key)) {
                evento.preventDefault();
            }
        });

        campo.addEventListener('input', () => {
            const limpio = campo.value.replace(prohibido, '');
            if (limpio !== campo.value) {
                campo.value = limpio;
            }
        });
    });
});

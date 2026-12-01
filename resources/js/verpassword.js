// Botón para ver u ocultar la contraseña (no valida nada, solo ayuda a ver lo que se escribe)
document.querySelectorAll("input[type='password']").forEach(function (input) {
    var boton = document.createElement("button");
    boton.type = "button";
    boton.className = "btn-ver-pass";
    boton.setAttribute("aria-label", "Mostrar u ocultar contraseña");
    boton.innerHTML = '<i class="fa-solid fa-eye"></i>';

    boton.addEventListener("click", function () {
        var oculto = input.type === "password";
        input.type = oculto ? "text" : "password";
        boton.innerHTML = '<i class="fa-solid ' + (oculto ? "fa-eye-slash" : "fa-eye") + '"></i>';
    });

    var envoltura = document.createElement("div");
    envoltura.className = "pass-wrap";
    input.parentNode.insertBefore(envoltura, input);
    envoltura.appendChild(input);
    envoltura.appendChild(boton);
});

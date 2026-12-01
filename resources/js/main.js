document.addEventListener('DOMContentLoaded', () => {

    // Variable para simular si el usuario inició sesión (false = No ha iniciado sesión)
    const usuarioAutenticado = false; 

    // 1. Clic en "Gestión de Equipos"
    document.getElementById('cardGestion').addEventListener('click', () => {
        if (!usuarioAutenticado) {
            Swal.fire({
                title: '<strong>Gestión de Equipos</strong>',
                icon: 'info',
                html: `
                    <p style="text-align:left;">Para gestionar un equipo necesitas tener una cuenta activa. Desde aquí podrás:</p>
                    <ul style="text-align:left; margin-left: 15px;">
                        <li>Inscribir tu plantilla de jugadores.</li>
                        <li>Subir tu escudo y colores corporativos.</li>
                        <li>Asignar director técnico.</li>
                    </ul>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión',
                cancelButtonText: '<i class="fa-solid fa-user-plus"></i> Registrarse',
                confirmButtonColor: '#2d6a4f',
                cancelButtonColor: '#52b788'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = (window.FUTPLAY_RUTAS || {}).login || '/login';
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.location.href = (window.FUTPLAY_RUTAS || {}).registro || '/registro';
                }
            });
        }
    });

    // 2. Clic en "Tablas de Posiciones"
    document.getElementById('cardPosiciones').addEventListener('click', () => {
        Swal.fire({
            title: '<strong>Tabla de Posiciones Generales</strong>',
            icon: 'info',
            html: `
                <table style="width:100%; border-collapse: collapse; text-align:center; margin-top:10px;">
                    <thead>
                        <tr style="background-color: #2d6a4f; color: white;">
                            <th style="padding: 6px;">Equipo</th>
                            <th>PJ</th>
                            <th>PG</th>
                            <th>PTS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 6px; text-align:left;">⚽ Halcones FC</td>
                            <td>5</td>
                            <td>4</td>
                            <td><b>13</b></td>
                        </tr>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 6px; text-align:left;">⚽ Real Bogotá</td>
                            <td>5</td>
                            <td>3</td>
                            <td><b>10</b></td>
                        </tr>
                        <tr>
                            <td style="padding: 6px; text-align:left;">⚽ Deportivo Sena</td>
                            <td>5</td>
                            <td>2</td>
                            <td><b>7</b></td>
                        </tr>
                    </tbody>
                </table>
                <p style="margin-top: 15px; font-size: 0.85rem; color: #555;">
                    Regístrate para ver detalles de goleadores y tarjetas.
                </p>
            `,
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#2d6a4f'
        });
    });

    // 3. Clic en "Programación de Partidos"
    document.getElementById('cardProgramacion').addEventListener('click', () => {
        Swal.fire({
            title: '<strong>Próxima Fecha de Partidos</strong>',
            icon: 'info',
            html: `
                <div style="text-align: left; background: #e8f5e9; padding: 10px; border-radius: 8px; margin-bottom: 8px;">
                    <strong style="color: #1b4332;">Halcones FC vs Real Bogotá</strong><br>
                    <small>📅 Sábado, 15 de Octubre - 03:00 PM | 🏟️ Cancha Principal</small>
                </div>
                <div style="text-align: left; background: #e8f5e9; padding: 10px; border-radius: 8px;">
                    <strong style="color: #1b4332;">Deportivo Sena vs Futboleros</strong><br>
                    <small>📅 Domingo, 16 de Octubre - 10:00 AM | 🏟️ Cancha 2</small>
                </div>
            `,
            confirmButtonText: 'Cerrar',
            confirmButtonColor: '#2d6a4f'
        });
    });

    // 4. Clic en "Unirse al Torneo"
    document.getElementById('btnUnirseTorneo').addEventListener('click', () => {
        Swal.fire({
            title: '¡Inscribe tu equipo!',
            text: '¿Quieres competir en el torneo FutPlay? Crea una cuenta o ingresa con tus credenciales para continuar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Crear Cuenta',
            cancelButtonText: 'Volver',
            confirmButtonColor: '#2d6a4f',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = (window.FUTPLAY_RUTAS || {}).registro || '/registro';
            }
        });
    });
});
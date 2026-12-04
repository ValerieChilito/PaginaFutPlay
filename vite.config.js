import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                'resources/css/componentes/base.css',
                'resources/css/componentes/cabecera.css',
                'resources/css/componentes/pie.css',
                'resources/css/componentes/alertas.css',
                'resources/css/componentes/modales.css',
                'resources/css/componentes/panelComun.css',
                'resources/css/auth/formulario.css',
                'resources/css/auth/enlaces.css',
                'resources/css/paginas/inicio.css',
                'resources/css/reportes/reporte.css',
                'resources/css/movil/movil.css',
                'resources/css/dashboards/dashboardBase.css',
                'resources/css/dashboards/dashboardJugador.css',
                'resources/css/dashboards/dashboardOrganizador.css',
                'resources/css/dashboards/dashboardArbitro.css',
                'resources/css/dashboards/dashboardEntrenador.css',
                'resources/css/dashboards/dashboardAdministrador.css',
                'resources/js/componentes/verPassword.js',
                'resources/js/componentes/bloqueoEntradas.js',
                'resources/js/auth/validacionAuth.js',
                'resources/js/auth/codigoAdmin.js',
                'resources/js/paginas/inicio.js',
                'resources/js/reportes/reporte.js',
                'resources/js/movil/app.js',
                'resources/js/dashboards/navegacion.js',
                'resources/js/dashboards/jugador.js',
                'resources/js/dashboards/organizador.js',
                'resources/js/dashboards/arbitro.js',
                'resources/js/dashboards/entrenador.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});

<?php $__env->startSection('titulo', 'FutPlay - Panel del Jugador'); ?>
<?php $__env->startSection('claseBody', 'body-dashboard'); ?>

<?php $__env->startPush('estilos'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/dashboards/dashboardJugador.css']); ?>
<?php $__env->stopPush(); ?>

<?php
    $sancionado = $sanciones->where('estado', 'Vigente')->isNotEmpty();
?>

<?php $__env->startSection('contenido'); ?>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fa-solid fa-futbol logo-icon"></i>
                <h2>FutPlay Panel</h2>
            </div>

            <nav class="sidebar-menu">
                <button type="button" class="menu-item active" data-seccion-destino="perfil">
                    <i class="fa-solid fa-user"></i> <span>Mi Perfil</span>
                </button>
                <button type="button" class="menu-item" data-seccion-destino="equipos">
                    <i class="fa-solid fa-users"></i> <span>Mis Equipos</span>
                </button>
                <button type="button" class="menu-item" data-seccion-destino="torneos">
                    <i class="fa-solid fa-trophy"></i> <span>Torneos Activos</span>
                </button>
                <button type="button" class="menu-item" data-seccion-destino="tarjetas">
                    <i class="fa-solid fa-note-sticky"></i> <span>Tarjetas y Estado</span>
                </button>
                <button type="button" class="menu-item" data-seccion-destino="estadisticas">
                    <i class="fa-solid fa-chart-line"></i> <span>Estadísticas</span>
                </button>
            </nav>

            <div class="sidebar-footer">
                <a href="<?php echo e(route('inicio')); ?>" class="btn-volver">
                    <i class="fa-solid fa-house"></i> Volver al Inicio
                </a>
                <button type="button" class="btn-cerrar-sesion" data-cerrar-sesion data-texto="Saldrás de tu panel de jugador.">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                </button>
            </div>
        </aside>

        <main class="dashboard-content">
            <header class="top-header">
                <div class="user-greeting">
                    <h1>Perfil de Jugador / Usuario</h1>
                    <p>Bienvenido, <strong><?php echo e($sesion['nombre']); ?></strong> (Rol: <span>Jugador</span>)</p>
                </div>
                <div class="header-acciones">
                    <?php if($sancionado): ?>
                        <span class="estado-badge sancionado">
                            <i class="fa-solid fa-circle-exclamation"></i> Sancionado
                        </span>
                    <?php else: ?>
                        <span class="estado-badge disponible">
                            <i class="fa-solid fa-circle-check"></i> Habilitado para Jugar
                        </span>
                    <?php endif; ?>
                    <button type="button" class="btn-logout-header" data-cerrar-sesion data-texto="Saldrás de tu panel de jugador.">
                        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                    </button>
                </div>
            </header>

            <?php echo $__env->make('partials.mensajes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div id="seccion-perfil" class="seccion-panel activa">
                <div class="cards-grid">
                    <div class="card-metric">
                        <div class="icon-box green"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <h3>Partidos Jugados</h3>
                            <span class="number"><?php echo e($estadisticas->partidos ?? 0); ?></span>
                        </div>
                    </div>

                    <div class="card-metric">
                        <div class="icon-box gold"><i class="fa-solid fa-soccer-ball"></i></div>
                        <div>
                            <h3>Goles Anotados</h3>
                            <span class="number"><?php echo e($estadisticas->goles ?? 0); ?></span>
                        </div>
                    </div>

                    <div class="card-metric">
                        <div class="icon-box yellow"><i class="fa-solid fa-square"></i></div>
                        <div>
                            <h3>Tarjetas Amarillas</h3>
                            <span class="number"><?php echo e($estadisticas->amarillas ?? 0); ?></span>
                        </div>
                    </div>

                    <div class="card-metric">
                        <div class="icon-box red"><i class="fa-solid fa-square"></i></div>
                        <div>
                            <h3>Tarjetas Rojas</h3>
                            <span class="number"><?php echo e($estadisticas->rojas ?? 0); ?></span>
                        </div>
                    </div>
                </div>

                <div class="tabla-contenedor espaciado-superior">
                    <h3><i class="fa-solid fa-calendar-days"></i> Próximos Encuentros Programados</h3>
                    <table class="tabla-general">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Rival</th>
                                <th>Cancha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $encuentros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $encuentro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $rival = in_array($encuentro->id_equipo_local, $idsEquipos) ? $encuentro->visitante->nombre : $encuentro->local->nombre;
                                    $fecha = $encuentro->fecha->format('d/m/Y');
                                ?>
                                <tr>
                                    <td><?php echo e($fecha); ?></td>
                                    <td><?php echo e($rival); ?></td>
                                    <td><?php echo e($encuentro->torneo->cancha); ?></td>
                                    <td><?php echo e($encuentro->estado); ?></td>
                                    <td>
                                        <button type="button" class="btn-ver" data-detalle-partido data-rival="<?php echo e($rival); ?>" data-fecha="<?php echo e($fecha); ?>" data-cancha="<?php echo e($encuentro->torneo->cancha); ?>">Ver</button>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="5" class="fila-vacia">Aún no tienes encuentros programados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="seccion-equipos" class="seccion-panel">
                <h3><i class="fa-solid fa-users"></i> Mis Equipos Registrados</h3>
                <div class="tabla-contenedor">
                    <table class="tabla-general">
                        <thead>
                            <tr>
                                <th>Equipo</th>
                                <th>Categoría</th>
                                <th>Posición Jugador</th>
                                <th>Dorsal</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $equipos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($equipo->nombre); ?></td>
                                    <td><?php echo e($equipo->categoria->nombre_categoria ?? '-'); ?></td>
                                    <td><?php echo e($posiciones ?: '-'); ?></td>
                                    <td><?php echo e($equipo->numero_camiseta ?: '-'); ?></td>
                                    <td>-</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="5" class="fila-vacia">Todavía no perteneces a ningún equipo. Inscríbete en un torneo para crear el tuyo.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="seccion-torneos" class="seccion-panel">
                <h3><i class="fa-solid fa-trophy"></i> Torneos Activos</h3>
                <div class="tabla-contenedor">
                    <table class="tabla-general">
                        <thead>
                            <tr>
                                <th>Nombre del Torneo</th>
                                <th>Sede</th>
                                <th>Fecha de Inicio</th>
                                <th>Premio</th>
                                <th>Cupos</th>
                                <th>Inscripción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $torneos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $torneo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><strong><?php echo e($torneo->nombre); ?></strong><br><small><?php echo e($torneo->categoria->nombre_categoria); ?></small></td>
                                    <td><?php echo e($torneo->cancha); ?><br><small><?php echo e($torneo->localidad->nombre); ?></small></td>
                                    <td><?php echo e($torneo->fecha_inicio->format('d/m/Y')); ?></td>
                                    <td>$<?php echo e(number_format($torneo->premio, 0, ',', '.')); ?></td>
                                    <td><?php echo e($torneo->ocupados); ?> / <?php echo e($torneo->cupos_maximos); ?></td>
                                    <td>
                                        <?php if(in_array($torneo->id_torneo, $inscritos)): ?>
                                            <span class="texto-ok">Inscrito ✔</span>
                                        <?php elseif($torneo->ocupados >= $torneo->cupos_maximos): ?>
                                            <span class="texto-error">Cupos llenos</span>
                                        <?php else: ?>
                                            <form action="<?php echo e(route('jugador.inscribir', $torneo->id_torneo)); ?>" method="POST" class="form-inscribir" novalidate>
                                                <?php echo csrf_field(); ?>
                                                <input type="text" name="nombre_equipo" maxlength="20" placeholder="Nombre de tu equipo" required>
                                                <button type="submit" class="btn-ver">Inscribir mi equipo</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="6" class="fila-vacia">Aún no hay torneos publicados. Vuelve pronto.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="seccion-tarjetas" class="seccion-panel">
                <h3><i class="fa-solid fa-triangle-exclamation"></i> Estado Disciplinario e Historial de Tarjetas</h3>
                <div class="tabla-contenedor">
                    <table class="tabla-general">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Torneo</th>
                                <th>Tipo de Sanción / Tarjeta</th>
                                <th>Motivo</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $sanciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sancion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e(\Illuminate\Support\Carbon::parse($sancion->fecha)->format('d/m/Y')); ?></td>
                                    <td><?php echo e($sancion->torneo->nombre ?? '-'); ?></td>
                                    <td><?php echo e($sancion->tipo); ?></td>
                                    <td><?php echo e($sancion->motivo); ?></td>
                                    <td><?php echo e($sancion->estado); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="5" class="fila-vacia">Sin tarjetas ni sanciones. ¡Buen juego limpio!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="seccion-estadisticas" class="seccion-panel">
                <h3><i class="fa-solid fa-chart-line"></i> Rendimiento Deportivo</h3>
                <div class="cards-grid">
                    <div class="card-metric">
                        <div class="icon-box green"><i class="fa-solid fa-clock"></i></div>
                        <div>
                            <h3>Minutos Jugados</h3>
                            <span class="number"><?php echo e($estadisticas->minutos ?? 0); ?> min</span>
                        </div>
                    </div>

                    <div class="card-metric">
                        <div class="icon-box gold"><i class="fa-solid fa-handshake"></i></div>
                        <div>
                            <h3>Asistencias</h3>
                            <span class="number"><?php echo e($estadisticas->asistencias ?? 0); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/dashboards/jugador.js']); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/dashboards/jugador.blade.php ENDPATH**/ ?>
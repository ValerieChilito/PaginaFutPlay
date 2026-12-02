<?php $__env->startSection('titulo', 'FutPlay - Panel Organizador'); ?>

<?php $__env->startPush('estilos'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/dashboards/dashboardOrganizador.css']); ?>
<?php $__env->stopPush(); ?>

<?php
    $limites = config('limites');
?>

<?php $__env->startSection('contenido'); ?>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2><i class="fa-solid fa-trophy"></i> FP Organizador</h2>
            <nav class="menu-nav">
                <a href="#mis-torneos" data-seccion-destino="mis-torneos" class="activo"><i class="fa-solid fa-list-check"></i> Mis Torneos</a>
                <a href="#crear-torneo" data-seccion-destino="crear-torneo"><i class="fa-solid fa-plus-circle"></i> Crear Torneo</a>
                <a href="#solicitar-arbitros" data-seccion-destino="solicitar-arbitros"><i class="fa-solid fa-bullhorn"></i> Solicitar Árbitros</a>
                <a href="#equipos-inscritos" data-seccion-destino="equipos-inscritos"><i class="fa-solid fa-users"></i> Equipos Inscritos</a>
            </nav>
            <div class="sidebar-footer">
                <a href="<?php echo e(route('inicio')); ?>" class="btn-sidebar-home"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
                <button type="button" class="btn-sidebar-logout" data-cerrar-sesion data-texto="Saldrás de tu panel de organizador."><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
            </div>
        </aside>

        <main class="content-main">
            <header class="top-header">
                <div>
                    <h1>Perfil de Organizador</h1>
                    <p>Bienvenido, <strong class="nombre-resaltado"><?php echo e($sesion['nombre']); ?></strong></p>
                </div>
                <div>
                    <span class="badge-rol"><i class="fa-solid fa-circle-check"></i> Organizador de Torneos</span>
                </div>
            </header>

            <?php echo $__env->make('partials.mensajes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <section class="card-panel seccion-panel" id="seccion-mis-torneos">
                <h3><i class="fa-solid fa-trophy"></i> Mis Torneos Publicados</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Torneo</th>
                                <th>Localidad</th>
                                <th>Categoría</th>
                                <th>Cancha</th>
                                <th>Premio</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Cupos</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-torneos-organizador">
                            <?php $__empty_1 = true; $__currentLoopData = $torneos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $torneo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><strong><?php echo e($torneo->nombre); ?></strong></td>
                                    <td><?php echo e($torneo->localidad->nombre); ?></td>
                                    <td><?php echo e($torneo->categoria->nombre_categoria); ?></td>
                                    <td><?php echo e($torneo->cancha); ?></td>
                                    <td>$<?php echo e(number_format($torneo->premio, 0, ',', '.')); ?></td>
                                    <td><?php echo e($torneo->fecha_inicio->format('d/m/Y')); ?></td>
                                    <td><?php echo e($torneo->fecha_fin ? $torneo->fecha_fin->format('d/m/Y') : 'No definida'); ?></td>
                                    <td><?php echo e($torneo->cupos_maximos); ?></td>
                                    <td><?php echo e($torneo->estado); ?></td>
                                    <td>
                                        <form action="<?php echo e(route('torneos.destroy', $torneo->id_torneo)); ?>" method="POST" class="form-en-linea" data-confirmar="¿Eliminar el torneo <?php echo e($torneo->nombre); ?>? Esta acción no se puede deshacer.">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-del-sm"><i class="fa-solid fa-trash"></i> Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="10" class="fila-vacia">No has publicado ningún torneo aún.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-crear-torneo">
                <h3><i class="fa-solid fa-bullhorn"></i> Publicar Nuevo Torneo</h3>

                <form id="form-crear-torneo" action="<?php echo e(route('torneos.store')); ?>" method="POST" class="form-grid-2" novalidate
                    data-fecha-min="<?php echo e($limites['fechas']['min']); ?>" data-fecha-max="<?php echo e($limites['fechas']['max']); ?>"
                    data-cupo-min="<?php echo e($limites['cupos']['min']); ?>" data-cupo-max="<?php echo e($limites['cupos']['max']); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="form-control-custom">
                        <label for="nombre">Nombre del Torneo (Máx. 20 carac.)</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo e(old('nombre')); ?>" maxlength="20" placeholder="Ej. Copa Verano" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="id_localidad">Localidad</label>
                        <select id="id_localidad" name="id_localidad" required>
                            <option value="">Selecciona una localidad...</option>
                            <?php $__currentLoopData = $localidades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $localidad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($localidad->id_localidad); ?>" <?php if((string) old('id_localidad') === (string) $localidad->id_localidad): echo 'selected'; endif; ?>><?php echo e($localidad->nombre); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="form-control-custom">
                        <label for="id_categoria">Categoría</label>
                        <select id="id_categoria" name="id_categoria" required>
                            <option value="">Selecciona una categoría...</option>
                            <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($categoria->id_categoria); ?>" <?php if((string) old('id_categoria') === (string) $categoria->id_categoria): echo 'selected'; endif; ?>><?php echo e($categoria->nombre_categoria); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="form-control-custom">
                        <label for="cupos_maximos">Cupos Máximos (par, máx. <?php echo e($limites['cupos']['max']); ?>)</label>
                        <input type="number" id="cupos_maximos" name="cupos_maximos" value="<?php echo e(old('cupos_maximos')); ?>" min="<?php echo e($limites['cupos']['min']); ?>" max="<?php echo e($limites['cupos']['max']); ?>" step="2" placeholder="Ej. 16" data-solo-numeros required>
                    </div>

                    <div class="form-control-custom">
                        <label for="cancha">Cancha</label>
                        <input type="text" id="cancha" name="cancha" value="<?php echo e(old('cancha')); ?>" maxlength="60" placeholder="Ej. Cancha El Campincito" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="premio">Precio del Premio (COP, entre $<?php echo e(number_format($limites['premio']['min'], 0, ',', '.')); ?> y $<?php echo e(number_format($limites['premio']['max'], 0, ',', '.')); ?>)</label>
                        <input type="text" id="premio" name="premio" value="<?php echo e(old('premio')); ?>" inputmode="numeric" maxlength="8" placeholder="Ej. 5000000" data-solo-numeros
                            data-rango data-min-valor="<?php echo e($limites['premio']['min']); ?>" data-max-valor="<?php echo e($limites['premio']['max']); ?>" data-etiqueta="El premio" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="fecha_inicio">Fecha de Inicio (2026 - 2027)</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?php echo e(old('fecha_inicio')); ?>" min="<?php echo e($limites['fechas']['min']); ?>" max="<?php echo e($limites['fechas']['max']); ?>" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="fecha_fin">Fecha de Fin (Opcional, 2026 - 2027)</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" value="<?php echo e(old('fecha_fin')); ?>" min="<?php echo e($limites['fechas']['min']); ?>" max="<?php echo e($limites['fechas']['max']); ?>">
                    </div>

                    <div class="form-group-full espaciado-boton">
                        <button type="submit" class="btn-submit-org">
                            <i class="fa-solid fa-plus-circle"></i> Publicar Torneo para Inscripciones
                        </button>
                    </div>
                </form>
            </section>

            <section class="card-panel seccion-panel" id="seccion-solicitar-arbitros">
                <h3><i class="fa-solid fa-bullhorn"></i> Solicitar Árbitros</h3>

                <?php if($torneos->isEmpty()): ?>
                    <p class="texto-suave">Primero publica un torneo para poder solicitar árbitros.</p>
                <?php else: ?>
                    <form id="form-solicitar-arbitro" action="<?php echo e(route('convocatorias.store')); ?>" method="POST" class="form-grid-3" novalidate>
                        <?php echo csrf_field(); ?>

                        <div class="form-control-custom">
                            <label for="id_torneo_convocatoria">Torneo</label>
                            <select id="id_torneo_convocatoria" name="id_torneo" required>
                                <?php $__currentLoopData = $torneos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $torneo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($torneo->id_torneo); ?>" <?php if((string) old('id_torneo') === (string) $torneo->id_torneo): echo 'selected'; endif; ?>><?php echo e($torneo->nombre); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="form-control-custom">
                            <label for="fecha_partido">Fecha del Partido</label>
                            <input type="date" id="fecha_partido" name="fecha_partido" value="<?php echo e(old('fecha_partido')); ?>" min="<?php echo e($limites['fechas']['min']); ?>" max="<?php echo e($limites['fechas']['max']); ?>" required>
                        </div>

                        <div class="form-control-custom">
                            <label for="pago">Pago al Árbitro (COP, entre $<?php echo e(number_format($limites['arbitro']['min'], 0, ',', '.')); ?> y $<?php echo e(number_format($limites['arbitro']['max'], 0, ',', '.')); ?>)</label>
                            <input type="text" id="pago" name="pago" value="<?php echo e(old('pago')); ?>" inputmode="numeric" maxlength="7" placeholder="Ej. 2500000" data-solo-numeros
                                data-rango data-min-valor="<?php echo e($limites['arbitro']['min']); ?>" data-max-valor="<?php echo e($limites['arbitro']['max']); ?>" data-etiqueta="El pago al árbitro" required>
                        </div>

                        <div class="form-group-full-3 espaciado-boton">
                            <button type="submit" class="btn-submit-org">
                                <i class="fa-solid fa-bullhorn"></i> Publicar Convocatoria
                            </button>
                        </div>
                    </form>
                <?php endif; ?>

                <div class="tabla-scroll espaciado-superior">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Torneo</th>
                                <th>Fecha</th>
                                <th>Pago</th>
                                <th>Árbitro Postulado</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $convocatorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $convocatoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $__empty_2 = true; $__currentLoopData = $convocatoria->postulaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $postulacion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <tr>
                                        <td><strong><?php echo e($convocatoria->torneo->nombre); ?></strong></td>
                                        <td><?php echo e($convocatoria->fecha_partido->format('d/m/Y')); ?></td>
                                        <td>$<?php echo e(number_format($convocatoria->pago, 0, ',', '.')); ?></td>
                                        <td><?php echo e($postulacion->arbitro->nombre); ?><?php if($postulacion->nota): ?><br><small><?php echo e($postulacion->nota); ?></small><?php endif; ?></td>
                                        <td><?php echo e($postulacion->estado); ?></td>
                                        <td>
                                            <?php if($postulacion->estado === 'Pendiente'): ?>
                                                <form action="<?php echo e(route('postulaciones.responder', $postulacion->id_postulacion)); ?>" method="POST" class="form-en-linea">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" name="estado" value="Aceptada" class="btn-ok-sm"><i class="fa-solid fa-check"></i> Aceptar</button>
                                                    <button type="submit" name="estado" value="Rechazada" class="btn-del-sm"><i class="fa-solid fa-xmark"></i> Rechazar</button>
                                                </form>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    <tr>
                                        <td><strong><?php echo e($convocatoria->torneo->nombre); ?></strong></td>
                                        <td><?php echo e($convocatoria->fecha_partido->format('d/m/Y')); ?></td>
                                        <td>$<?php echo e(number_format($convocatoria->pago, 0, ',', '.')); ?></td>
                                        <td colspan="3"><span class="texto-suave">Sin postulaciones aún</span></td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="6" class="fila-vacia">Aún no has publicado convocatorias.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-equipos-inscritos">
                <h3><i class="fa-solid fa-users"></i> Equipos Inscritos</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Equipo</th>
                                <th>Torneo</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $inscripciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inscripcion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><strong><?php echo e($inscripcion->equipo->nombre); ?></strong></td>
                                    <td><?php echo e($inscripcion->torneo->nombre); ?></td>
                                    <td><?php echo e($inscripcion->fecha->format('d/m/Y')); ?></td>
                                    <td><?php echo e($inscripcion->estado); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="fila-vacia">Aún no hay equipos inscritos en tus torneos.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <h3 class="espaciado-superior"><i class="fa-solid fa-clipboard-user"></i> Entrenadores que Aceptaron</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Entrenador</th>
                                <th>Torneo</th>
                                <th>Sueldo Acordado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $entrenadores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $respuesta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><strong><?php echo e($respuesta->entrenador->nombre); ?></strong></td>
                                    <td><?php echo e($respuesta->torneo->nombre); ?></td>
                                    <td>$<?php echo e(number_format($respuesta->pago, 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="3" class="fila-vacia">Ningún entrenador ha aceptado tus torneos todavía.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/componentes/bloqueoEntradas.js', 'resources/js/dashboards/organizador.js']); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/dashboards/organizador.blade.php ENDPATH**/ ?>
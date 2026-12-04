<?php $__env->startSection('titulo', 'FutPlay - Panel Administrador'); ?>

<?php $__env->startPush('estilos'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/dashboards/dashboardAdministrador.css']); ?>
<?php $__env->stopPush(); ?>

<?php
    $roles = ['jugador' => 'Jugador', 'organizador' => 'Organizador', 'arbitro' => 'Árbitro', 'entrenador' => 'Entrenador', 'administrador' => 'Administrador'];
?>

<?php $__env->startSection('contenido'); ?>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2><i class="fa-solid fa-user-shield"></i> FP Administrador</h2>
            <nav class="menu-nav">
                <a href="#resumen" data-seccion-destino="resumen" class="activo"><i class="fa-solid fa-chart-pie"></i> Resumen</a>
                <a href="#usuarios" data-seccion-destino="usuarios"><i class="fa-solid fa-users-gear"></i> Usuarios y Roles</a>
                <a href="#torneos" data-seccion-destino="torneos"><i class="fa-solid fa-trophy"></i> Torneos</a>
                <a href="#sueldos" data-seccion-destino="sueldos"><i class="fa-solid fa-money-bill-wave"></i> Sueldos</a>
                <a href="#reportes" data-seccion-destino="reportes"><i class="fa-solid fa-file-export"></i> Reportes</a>
            </nav>
            <div class="sidebar-footer">
                <a href="<?php echo e(route('inicio')); ?>" class="btn-sidebar-home"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
                <button type="button" class="btn-sidebar-logout" data-cerrar-sesion data-texto="Saldrás de tu panel de administrador."><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
            </div>
        </aside>

        <main class="content-main">
            <header class="top-header">
                <div>
                    <h1>Panel de Administración</h1>
                    <p>Bienvenido, <strong class="nombre-resaltado"><?php echo e($sesion['nombre']); ?></strong></p>
                </div>
                <div>
                    <span class="badge-rol"><i class="fa-solid fa-circle-check"></i> Administrador</span>
                </div>
            </header>

            <?php echo $__env->make('partials.mensajes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <section class="card-panel seccion-panel" id="seccion-resumen">
                <h3><i class="fa-solid fa-chart-pie"></i> Resumen del Sistema</h3>
                <div class="resumen-grid">
                    <div class="resumen-item"><span class="resumen-numero"><?php echo e($resumen['usuarios']); ?></span><span>Usuarios</span></div>
                    <div class="resumen-item"><span class="resumen-numero"><?php echo e($resumen['activos']); ?></span><span>Activos</span></div>
                    <div class="resumen-item"><span class="resumen-numero"><?php echo e($resumen['suspendidos']); ?></span><span>Suspendidos</span></div>
                    <div class="resumen-item"><span class="resumen-numero"><?php echo e($resumen['torneos']); ?></span><span>Torneos</span></div>
                    <div class="resumen-item"><span class="resumen-numero"><?php echo e($resumen['torneosActivos']); ?></span><span>Torneos activos</span></div>
                </div>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr><th>Rol</th><th>Cantidad</th></tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $codigo => $etiqueta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr><td><?php echo e($etiqueta); ?></td><td><?php echo e($porRol[$codigo] ?? 0); ?></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-usuarios">
                <h3><i class="fa-solid fa-users-gear"></i> Usuarios y Roles</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Documento</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $propio = (int) $usuario->id_persona === (int) $sesion['id_persona']; ?>
                                <tr>
                                    <td><strong><?php echo e($usuario->nombre); ?></strong></td>
                                    <td><?php echo e($usuario->tipo_documento); ?> <?php echo e($usuario->num_documento); ?></td>
                                    <td><?php echo e($usuario->correo); ?></td>
                                    <td><?php echo e($usuario->telefono ?? '-'); ?></td>
                                    <?php if($propio): ?>
                                        <td><?php echo e($roles[$usuario->rol] ?? $usuario->rol); ?></td>
                                        <td><?php echo e($usuario->estado); ?></td>
                                        <td>Tu cuenta</td>
                                    <?php else: ?>
                                        <td colspan="3">
                                            <form action="<?php echo e(route('admin.usuarios.update', $usuario->id_persona)); ?>" method="POST" class="form-fila">
                                                <?php echo csrf_field(); ?>
                                                <select name="rol">
                                                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $codigo => $etiqueta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($codigo); ?>" <?php if($usuario->rol === $codigo): echo 'selected'; endif; ?>><?php echo e($etiqueta); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <select name="estado">
                                                    <?php $__currentLoopData = ['Activo', 'Suspendido']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $estado): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($estado); ?>" <?php if($usuario->estado === $estado): echo 'selected'; endif; ?>><?php echo e($estado); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <button type="submit" class="btn-ok-sm"><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
                                            </form>
                                            <form action="<?php echo e(route('admin.usuarios.destroy', $usuario->id_persona)); ?>" method="POST" class="form-en-linea" data-confirmar="¿Eliminar la cuenta de <?php echo e($usuario->nombre); ?>?">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn-del-sm"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-torneos">
                <h3><i class="fa-solid fa-trophy"></i> Torneos</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Torneo</th>
                                <th>Organizador</th>
                                <th>Localidad</th>
                                <th>Cancha</th>
                                <th>Premio</th>
                                <th>Inicio</th>
                                <th>Equipos</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $torneos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $torneo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><strong><?php echo e($torneo->nombre); ?></strong><br><small><?php echo e($torneo->categoria->nombre_categoria); ?></small></td>
                                    <td><?php echo e($torneo->organizador->nombre); ?></td>
                                    <td><?php echo e($torneo->localidad->nombre); ?></td>
                                    <td><?php echo e($torneo->cancha); ?></td>
                                    <td>$<?php echo e(number_format($torneo->premio, 0, ',', '.')); ?></td>
                                    <td><?php echo e($torneo->fecha_inicio->format('d/m/Y')); ?></td>
                                    <td><?php echo e($torneo->inscripciones_count); ?> / <?php echo e($torneo->cupos_maximos); ?></td>
                                    <td>
                                        <form action="<?php echo e(route('admin.torneos.update', $torneo->id_torneo)); ?>" method="POST" class="form-fila">
                                            <?php echo csrf_field(); ?>
                                            <select name="estado">
                                                <?php $__currentLoopData = ['Activo', 'Cerrado', 'Cancelado']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $estado): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($estado); ?>" <?php if($torneo->estado === $estado): echo 'selected'; endif; ?>><?php echo e($estado); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <button type="submit" class="btn-ok-sm"><i class="fa-solid fa-floppy-disk"></i></button>
                                        </form>
                                        <form action="<?php echo e(route('admin.torneos.destroy', $torneo->id_torneo)); ?>" method="POST" class="form-en-linea" data-confirmar="¿Eliminar el torneo <?php echo e($torneo->nombre); ?>?">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-del-sm"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="8" class="fila-vacia">No hay torneos registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-sueldos">
                <h3><i class="fa-solid fa-money-bill-wave"></i> Sueldos de Árbitros y Entrenadores</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Sueldo</th>
                                <th>Disponibilidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $perfiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perfil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($perfil->primer_nombre); ?> <?php echo e($perfil->primer_apellido); ?></td>
                                    <td><?php echo e($perfil->correo); ?></td>
                                    <td><?php echo e($roles[$perfil->rol] ?? $perfil->rol); ?></td>
                                    <td><?php echo e($perfil->sueldo ? '$' . number_format($perfil->sueldo, 0, ',', '.') : 'Sin definir'); ?></td>
                                    <td><?php echo e($perfil->disponibilidad); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="5" class="fila-vacia">Aún no hay árbitros ni entrenadores con perfil.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-reportes">
                <h3><i class="fa-solid fa-file-export"></i> Reportes exportables</h3>
                <p class="texto-suave">Los reportes se generan al momento con los datos guardados en la base de datos. Los archivos CSV se abren directamente en Excel.</p>
                <div class="lista-reportes">
                    <a class="btn-ok-sm enlace-boton" href="<?php echo e(route('admin.reportes.resumen')); ?>"><i class="fa-solid fa-chart-column"></i> Reporte general (imprimir o PDF)</a>
                    <a class="btn-ok-sm enlace-boton" href="<?php echo e(route('admin.reportes.csv', 'usuarios')); ?>"><i class="fa-solid fa-file-csv"></i> Usuarios (CSV)</a>
                    <a class="btn-ok-sm enlace-boton" href="<?php echo e(route('admin.reportes.csv', 'torneos')); ?>"><i class="fa-solid fa-file-csv"></i> Torneos (CSV)</a>
                    <a class="btn-ok-sm enlace-boton" href="<?php echo e(route('admin.reportes.csv', 'inscripciones')); ?>"><i class="fa-solid fa-file-csv"></i> Inscripciones (CSV)</a>
                    <a class="btn-ok-sm enlace-boton" href="<?php echo e(route('admin.reportes.csv', 'sueldos')); ?>"><i class="fa-solid fa-file-csv"></i> Sueldos (CSV)</a>
                </div>
            </section>
        </main>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/dashboards/administrador.blade.php ENDPATH**/ ?>
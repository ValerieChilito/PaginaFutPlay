<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutPlay - Panel Organizador</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/dashboard.css']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.FUTPLAY_RUTAS = { login: "<?php echo e(route('login')); ?>", panel: "<?php echo e(route('panel')); ?>", salir: "<?php echo e(route('salir')); ?>" };
        window.FUTPLAY_SESION = <?php echo json_encode($sesion, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT, 512) ?>;
    </script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/auth.js', 'resources/js/dashboard-organizador.js']); ?>
</head>
<body>
    <style>
        body { margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background-color: #1b3b2b; color: #ffffff; display: flex; flex-direction: column; padding: 20px 15px; box-sizing: border-box; position: fixed; height: 100vh; left: 0; top: 0; z-index: 100; }
        .sidebar h2 { color: #ffffff; font-size: 1.4rem; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        .menu-nav { display: flex; flex-direction: column; gap: 8px; flex-grow: 1; }
        .menu-nav a { color: #d1d5db; text-decoration: none; padding: 12px 15px; border-radius: 8px; display: flex; align-items: center; gap: 12px; font-size: 0.95rem; transition: all 0.3s ease; }
        .menu-nav a:hover, .menu-nav a.activo { background-color: #2a9d8f; color: #ffffff; }
        .sidebar-footer { display: flex; flex-direction: column; gap: 10px; margin-top: auto; }
        .btn-sidebar-home, .btn-sidebar-logout { width: 100%; padding: 10px; border: none; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; font-weight: 600; text-decoration: none; box-sizing: border-box; }
        .btn-sidebar-home { background-color: #264653; color: #ffffff; }
        .btn-sidebar-logout { background-color: #e76f51; color: #ffffff; }
        .content-main { margin-left: 260px; padding: 30px; width: calc(100% - 260px); box-sizing: border-box; }
        .top-header { display: flex; justify-content: space-between; align-items: center; background-color: #ffffff; padding: 20px 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .top-header h1 { margin: 0 0 5px 0; font-size: 1.5rem; color: #2b2d42; }
        .top-header p { margin: 0; color: #6c757d; }
        .badge-rol { background-color: #e8f5e9; color: #2e7d32; padding: 6px 14px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; display: inline-flex; align-items: center; gap: 6px; }
        .card-panel { background-color: #ffffff; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card-panel h3 { margin-top: 0; margin-bottom: 20px; color: #1b3b2b; display: flex; align-items: center; gap: 10px; font-size: 1.2rem; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .form-group-full { grid-column: span 2; }
        .form-control-custom { display: flex; flex-direction: column; gap: 6px; }
        .form-control-custom label { font-weight: 600; font-size: 0.9rem; color: #495057; }
        .form-control-custom input { padding: 12px; border: 1px solid #ced4da; border-radius: 8px; font-size: 0.95rem; outline: none; transition: border-color 0.2s; }
        .form-control-custom input:focus { border-color: #2a9d8f; }
        .btn-submit-org { background-color: #2a9d8f; color: #ffffff; border: none; padding: 12px 20px; border-radius: 8px; font-size: 1rem; font-weight: bold; cursor: pointer; width: 100%; transition: background 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-submit-org:hover { background-color: #21867a; }
        .tabla-estilo { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .tabla-estilo th, .tabla-estilo td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #e9ecef; }
        .tabla-estilo th { background-color: #f8f9fa; color: #495057; font-weight: 600; }
    </style>

    <div class="dashboard-container">
        
        <!-- BARRA LATERAL -->
        <aside class="sidebar">
            <h2><i class="fa-solid fa-trophy"></i> FP Organizador</h2>
            <nav class="menu-nav">
                <a href="#mis-torneos" class="activo"><i class="fa-solid fa-list-check"></i> Mis Torneos</a>
                <a href="#crear-torneo"><i class="fa-solid fa-plus-circle"></i> Crear Torneo</a>
                <a href="#solicitud-arbitros"><i class="fa-solid fa-bullhorn"></i> Solicitar Árbitros</a>
                <a href="#equipos-inscritos"><i class="fa-solid fa-users"></i> Equipos Inscritos</a>
            </nav>
            <div class="sidebar-footer">
                <a href="<?php echo e(route('inicio')); ?>" class="btn-sidebar-home"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
                <button id="btn-cerrar-sesion" class="btn-sidebar-logout"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
            </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="content-main">
            <header class="top-header">
                <div>
                    <h1>Perfil de Organizador</h1>
                    <p>Bienvenido, <strong id="nombre-organizador" style="color: #2a9d8f;">Organizador</strong></p>
                </div>
                <div>
                    <span class="badge-rol"><i class="fa-solid fa-circle-check"></i> Organizador de Torneos</span>
                </div>
            </header>

            <!-- FORMULARIO CREAR TORNEO -->
            <section class="card-panel" id="crear-torneo">
                <h3><i class="fa-solid fa-bullhorn"></i> Publicar Nuevo Torneo</h3>
                
                <form id="form-crear-torneo" action="<?php echo e(route('torneos.store')); ?>" method="POST" class="form-grid-2">
                    <?php echo csrf_field(); ?>
                    
                    <div class="form-control-custom">
                        <label for="nombre">Nombre del Torneo (Máx. 20 carac.)</label>
                        <input type="text" id="nombre" name="nombre" maxlength="20" placeholder="Ej. Copa Verano" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="id_localidad">ID Localidad</label>
                        <input type="number" id="id_localidad" name="id_localidad" placeholder="Ej. 1" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="id_categoria">ID Categoría</label>
                        <input type="number" id="id_categoria" name="id_categoria" placeholder="Ej. 1" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="cupos_maximos">Cupos Máximos (par, máx. 16)</label>
                        <input type="number" id="cupos_maximos" name="cupos_maximos" min="2" max="16" step="2" placeholder="Ej. 16" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="fecha_inicio">Fecha de Inicio (2026 - 2030)</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" min="2026-01-01" max="2030-12-31" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="fecha_fin">Fecha de Fin (Opcional, 2026 - 2030)</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" min="2026-01-01" max="2030-12-31">
                    </div>

                    <!-- Campo oculto para el estado inicial predeterminado -->
                    <input type="hidden" name="estado" value="Activo">

                    <div class="form-group-full" style="margin-top: 10px;">
                        <button type="submit" class="btn-submit-org">
                            <i class="fa-solid fa-plus-circle"></i> Publicar Torneo para Inscripciones
                        </button>
                    </div>
                </form>
            </section>

            <!-- TABLA DE TORNEOS PUBLICADOS -->
            <section class="card-panel" id="mis-torneos">
                <h3><i class="fa-solid fa-trophy"></i> Mis Torneos Publicados</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Torneo</th>
                                <th>Localidad</th>
                                <th>Categoría</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Cupos</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-torneos-organizador">
    <?php if(isset($torneos)): ?>
        <?php $__empty_1 = true; $__currentLoopData = $torneos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $torneo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($torneo->nombre); ?></td>
                <td><?php echo e($torneo->id_localidad); ?></td>
                <td><?php echo e($torneo->id_categoria); ?></td>
                <td><?php echo e($torneo->fecha_inicio); ?></td>
                <td><?php echo e($torneo->fecha_fin ?? 'No definida'); ?></td>
                <td><?php echo e($torneo->cupos_maximos); ?></td>
                <td><?php echo e($torneo->estado); ?></td>
                <td>
                    <form action="<?php echo e(route('torneos.store')); ?>/<?php echo e($torneo->id_torneo); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-del-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="8" style="text-align: center; color: #888; padding: 20px;">
                    No has publicado ningún torneo aún.
                </td>
            </tr>
        <?php endif; ?>
    <?php endif; ?>
</tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>
</body>
</html><?php /**PATH C:\Users\Aprendiz\Downloads\FutPlay\resources\views/dashboard-organizador.blade.php ENDPATH**/ ?>
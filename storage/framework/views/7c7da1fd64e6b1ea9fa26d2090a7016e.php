
<?php if(session('mensaje')): ?>
    <div class="alerta-ok"><?php echo e(session('mensaje')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div class="alerta-error"><ul>
        <?php $__currentLoopData = collect($errors->all())->unique(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul></div>
<?php endif; ?>
<?php /**PATH C:\Users\Aprendiz\Downloads\FutPlay\resources\views/partials/mensajes.blade.php ENDPATH**/ ?>
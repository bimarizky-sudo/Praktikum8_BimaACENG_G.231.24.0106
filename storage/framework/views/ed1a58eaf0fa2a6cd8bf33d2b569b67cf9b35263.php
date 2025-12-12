

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Edit Program Studi</h2>
    <form action="<?php echo e(route('progdi.update', $progdi->id_progdi)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="form-group">
            <label>Nama Program Studi</label>
            <input type="text" name="nm_progdi" value="<?php echo e($progdi->nm_progdi); ?>" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Fakultas</label>
            <input type="text" name="nm_fakultas" value="<?php echo e($progdi->nm_fakultas); ?>" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Update</button>
        <a href="<?php echo e(route('progdi.index')); ?>" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Praktikum8\applarav9\resources\views/progdi/edit.blade.php ENDPATH**/ ?>
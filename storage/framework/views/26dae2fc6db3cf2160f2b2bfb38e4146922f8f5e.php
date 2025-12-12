

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Tambah Program Studi</h2>
    <form action="<?php echo e(route('progdi.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label>Nama Program Studi</label>
            <input type="text" name="nm_progdi" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Fakultas</label>
            <input type="text" name="nm_fakultas" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Simpan</button>
        <a href="<?php echo e(route('progdi.index')); ?>" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Praktikum8\applarav9\resources\views/progdi/create.blade.php ENDPATH**/ ?>


<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Daftar Program Studi</h2>
    <a href="<?php echo e(route('progdi.create')); ?>" class="btn btn-primary mb-3">Tambah Progdi</a>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>No.</th>
                <th>Nama Program Studi</th>
                <th>Fakultas</th>
                <th width="180px">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $progdis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($progdis->firstItem() + $index); ?></td>
                    <td><?php echo e($p->nm_progdi); ?></td>
                    <td><?php echo e($p->nm_fakultas); ?></td>
                    <td>
                        <a href="<?php echo e(route('progdi.edit', $p->id_progdi)); ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form action="<?php echo e(route('progdi.destroy', $p->id_progdi)); ?>" method="POST" style="display:inline-block;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin dihapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center">Data progdi kosong</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo $progdis->links(); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Praktikum8\applarav9\resources\views/progdi/index.blade.php ENDPATH**/ ?>
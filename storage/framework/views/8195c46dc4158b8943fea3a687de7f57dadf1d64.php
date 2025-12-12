

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Data Pribadi Mahasiswa</h2>
    <a href="<?php echo e(route('pribadi.create')); ?>" class="btn btn-primary mb-3">Tambah Data</a>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>NIK</th>
                <th>Nama Mahasiswa</th>
                <th>Tempat / Tanggal Lahir</th>
                <th width="200px">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pribadis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($pribadis->firstItem() + $index); ?></td>
                <td><?php echo e($pr->nik); ?></td>
                <td><?php echo e($pr->nama_mahasiswa); ?></td>
                <td><?php echo e($pr->tempat_lahir); ?> / <?php echo e($pr->tanggal_lahir); ?></td>
                <td>
                    <a class="btn btn-warning btn-sm" href="<?php echo e(route('pribadi.edit', $pr->id)); ?>">Edit</a>
                    <form action="<?php echo e(route('pribadi.destroy', $pr->id)); ?>" method="POST" style="display:inline-block;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center">Data kosong</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <?php echo $pribadis->links(); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Praktikum8\applarav9\resources\views/pribadi/index.blade.php ENDPATH**/ ?>
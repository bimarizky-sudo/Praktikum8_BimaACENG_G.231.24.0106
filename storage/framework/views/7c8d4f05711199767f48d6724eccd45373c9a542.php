

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Daftar Ulang Mahasiswa Baru</h2>
    <hr>

    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <form action="<?php echo e(route('mahasiswa.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id_pri" value="<?php echo e($pribadi->id); ?>">

        <div class="form-group">
            <label>Program Studi</label>
            <select name="id_pro" class="form-control" required>
                <option value="">-- Pilih Program Studi --</option>
                <?php $__currentLoopData = $progdi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pro->id_progdi); ?>"><?php echo e($pro->nm_progdi); ?> / <?php echo e($pro->nm_fakultas); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
        </div>

        <div class="form-group">
            <label>NIK</label>
            <input type="text" class="form-control" value="<?php echo e($pribadi->nik); ?>" disabled>
        </div>

        <div class="form-group">
            <label>Nama Mahasiswa</label>
            <input type="text" class="form-control" value="<?php echo e($pribadi->nama_mahasiswa); ?>" disabled>
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
        <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Praktikum8\applarav9\resources\views/mahasiswa/daftar.blade.php ENDPATH**/ ?>
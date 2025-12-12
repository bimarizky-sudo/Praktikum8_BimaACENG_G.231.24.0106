

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Data Mahasiswa USM</h2>

    <!-- Form Search -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form class="row g-2" method="GET" action="<?php echo e(route('search')); ?>">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Cari NIK / Nama / NIM" value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Pesan sukses / error -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Tabel Mahasiswa -->
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle text-center mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No.</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Tempat / Tgl Lahir</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $mahasiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($mahasiswa->firstItem() + $index); ?></td>
                    <td><?php echo e($mhs->nik); ?></td>
                    <td><?php echo e($mhs->nama_mahasiswa); ?></td>
                    <td><?php echo e($mhs->tempat_lahir); ?> / <?php echo e(\Carbon\Carbon::parse($mhs->tanggal_lahir)->format('d-m-Y')); ?></td>
                    <td>
                        <?php if(empty($mhs->nim)): ?>
                            <!-- Belum daftar ulang -->
                            <a href="<?php echo e(route('mahasiswa.daftar', $mhs->id)); ?>" class="btn btn-primary btn-sm rounded-pill px-4">Belum DU</a>
                        <?php else: ?>
                            <!-- Sudah daftar ulang -->
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Sudah Daftar Ulang</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center py-4">Data mahasiswa tidak ditemukan.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        <?php echo $mahasiswa->links('pagination::bootstrap-5'); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Praktikum8\applarav9\resources\views/mahasiswa/index.blade.php ENDPATH**/ ?>
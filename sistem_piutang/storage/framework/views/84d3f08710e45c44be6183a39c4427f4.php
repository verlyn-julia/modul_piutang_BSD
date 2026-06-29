<?php $__env->startSection('title', 'Detail Konsumen'); ?>
<?php $__env->startSection('page-title', 'Detail Konsumen'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center mb-4">
    <a href="<?php echo e(route('konsumen.index')); ?>" class="btn btn-outline-secondary btn-sm me-3"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h5 class="mb-0 fw-bold"><?php echo e($konsumen->nama); ?></h5>
        <small class="text-muted">Detail konsumen & riwayat piutang</small>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header fw-semibold">Informasi Konsumen</div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td class="text-muted" width="90">Nama</td><td class="fw-semibold"><?php echo e($konsumen->nama); ?></td></tr>
                    <tr><td class="text-muted">No Telp</td><td><?php echo e($konsumen->no_telp); ?></td></tr>
                    <tr><td class="text-muted">Alamat</td><td><?php echo e($konsumen->alamat); ?></td></tr>
                    <tr><td class="text-muted">Email</td><td><?php echo e($konsumen->email ?? '-'); ?></td></tr>
                </table>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body text-center">
                <div class="text-muted" style="font-size:12px;">Total Piutang Aktif</div>
                <div class="fw-bold fs-4 text-danger">Rp <?php echo e(number_format($totalPiutang, 0, ',', '.')); ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center fw-semibold">
                Riwayat Piutang
                <a href="<?php echo e(route('piutang.create')); ?>" class="btn btn-sm btn-primary">+ Piutang Baru</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="px-3">No Faktur</th>
                            <th>Total</th>
                            <th>Sisa</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $piutangList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-3"><a href="<?php echo e(route('piutang.show', $p->id)); ?>"><?php echo e($p->no_faktur); ?></a></td>
                            <td>Rp <?php echo e(number_format($p->total_piutang, 0, ',', '.')); ?></td>
                            <td>Rp <?php echo e(number_format($p->sisa_piutang, 0, ',', '.')); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y')); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($p->status); ?> rounded-pill px-2">
                                    <?php echo e($p->status === 'belum_bayar' ? 'Belum Bayar' : ucfirst($p->status)); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada piutang</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\modul_piutang\sistem_piutang\resources\views/konsumen/show.blade.php ENDPATH**/ ?>
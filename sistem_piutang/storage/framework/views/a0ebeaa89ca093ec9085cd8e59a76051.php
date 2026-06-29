<?php $__env->startSection('title', 'Data Konsumen'); ?>
<?php $__env->startSection('page-title', 'Data Konsumen'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Data Konsumen</h5>
        <small class="text-muted">Kelola master data konsumen</small>
    </div>
    <a href="<?php echo e(route('konsumen.create')); ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Tambah Konsumen
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-4">No</th>
                        <th>Nama</th>
                        <th>No Telp</th>
                        <th>Alamat</th>
                        <th>Total Piutang Aktif</th>
                        <th>Faktur</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $konsumen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4"><?php echo e($konsumen->firstItem() + $i); ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo e($k->nama); ?></div>
                                <?php if($k->email): ?> <small class="text-muted"><?php echo e($k->email); ?></small> <?php endif; ?>
                            </td>
                            <td><?php echo e($k->no_telp); ?></td>
                            <td><small class="text-muted"><?php echo e(Str::limit($k->alamat, 40)); ?></small></td>
                            <td class="<?php echo e($k->total_piutang > 0 ? 'text-danger fw-semibold' : 'text-muted'); ?>">
                                Rp <?php echo e(number_format($k->total_piutang ?? 0, 0, ',', '.')); ?>

                            </td>
                            <td><span class="badge bg-secondary rounded-pill"><?php echo e($k->jumlah_faktur ?? 0); ?></span></td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="<?php echo e(route('konsumen.show', $k->id)); ?>" class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('konsumen.edit', $k->id)); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?php echo e(route('konsumen.destroy', $k->id)); ?>" method="POST"
                                          onsubmit="return confirm('Hapus konsumen ini?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-people fs-2"></i>
                                <p class="mt-2">Belum ada data konsumen</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($konsumen->hasPages()): ?>
        <div class="card-footer"><?php echo e($konsumen->withQueryString()->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\modul_piutang\sistem_piutang\resources\views/konsumen/index.blade.php ENDPATH**/ ?>
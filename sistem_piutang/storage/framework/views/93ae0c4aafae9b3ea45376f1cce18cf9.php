<?php $__env->startSection('title', 'Detail Piutang'); ?>
<?php $__env->startSection('page-title', 'Detail Piutang'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center mb-4">
    <a href="<?php echo e(route('piutang.index')); ?>" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="mb-0 fw-bold"><?php echo e($piutang->no_faktur); ?></h5>
        <small class="text-muted">Detail piutang</small>
    </div>
    <?php if($piutang->status !== 'lunas'): ?>
        <div class="ms-auto">
            <a href="<?php echo e(route('pembayaran.create', ['piutang_id' => $piutang->id])); ?>" class="btn btn-success">
                <i class="bi bi-cash me-1"></i> Input Pembayaran
            </a>
        </div>
    <?php endif; ?>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header fw-semibold">Informasi Piutang</div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td class="text-muted" width="130">No Faktur</td>
                        <td class="fw-semibold"><?php echo e($piutang->no_faktur); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Konsumen</td>
                        <td class="fw-semibold"><?php echo e($piutang->nama_konsumen); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">No Telp</td>
                        <td><?php echo e($piutang->no_telp); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Alamat</td>
                        <td><?php echo e($piutang->alamat); ?></td>
                    </tr>
                    <tr><td colspan="2"><hr class="my-2"></td></tr>
                    <tr>
                        <td class="text-muted">Total Piutang</td>
                        <td class="fw-bold">Rp <?php echo e(number_format($piutang->total_piutang, 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Terbayar</td>
                        <td class="text-success fw-semibold">
                            Rp <?php echo e(number_format($piutang->total_piutang - $piutang->sisa_piutang, 0, ',', '.')); ?>

                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Sisa Piutang</td>
                        <td class="text-danger fw-bold fs-6">Rp <?php echo e(number_format($piutang->sisa_piutang, 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jatuh Tempo</td>
                        <td><?php echo e(\Carbon\Carbon::parse($piutang->jatuh_tempo)->format('d F Y')); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            <?php if($piutang->status === 'lunas'): ?>
                                <span class="badge badge-lunas rounded-pill px-3">Lunas</span>
                            <?php elseif($piutang->status === 'sebagian'): ?>
                                <span class="badge badge-sebagian rounded-pill px-3">Sebagian</span>
                            <?php else: ?>
                                <span class="badge badge-belum_bayar rounded-pill px-3">Belum Bayar</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php if($piutang->keterangan): ?>
                    <tr>
                        <td class="text-muted">Keterangan</td>
                        <td><?php echo e($piutang->keterangan); ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <!-- Progress bayar -->
        <?php $persen = $piutang->total_piutang > 0 ? ($piutang->total_piutang - $piutang->sisa_piutang) / $piutang->total_piutang * 100 : 0; ?>
        <div class="card mt-3">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted" style="font-size:13px;">Progress Pembayaran</span>
                    <span class="fw-semibold" style="font-size:13px;"><?php echo e(number_format($persen, 1)); ?>%</span>
                </div>
                <div class="progress" style="height:10px; border-radius:10px;">
                    <div class="progress-bar bg-success" style="width:<?php echo e($persen); ?>%; border-radius:10px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header fw-semibold">Riwayat Pembayaran</div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $riwayatPembayaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex align-items-center px-4 py-3 border-bottom">
                        <div class="me-3">
                            <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center"
                                 style="width:40px;height:40px;">
                                <i class="bi bi-cash text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="font-size:14px;">
                                Rp <?php echo e(number_format($r->jumlah_bayar, 0, ',', '.')); ?>

                            </div>
                            <small class="text-muted">
                                <?php echo e(\Carbon\Carbon::parse($r->tanggal_bayar)->format('d M Y')); ?> &bull;
                                <?php echo e(ucfirst($r->metode_bayar)); ?>

                                <?php if($r->catatan): ?> &bull; <?php echo e($r->catatan); ?> <?php endif; ?>
                            </small>
                        </div>
                        <form action="<?php echo e(route('pembayaran.destroy', $r->id)); ?>" method="POST"
                              onsubmit="return confirm('Hapus pembayaran ini? Sisa piutang akan dikembalikan.')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-credit-card fs-2"></i>
                        <p class="mt-2">Belum ada pembayaran</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\modul_piutang\sistem_piutang\resources\views/piutang/show.blade.php ENDPATH**/ ?>
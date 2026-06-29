<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('styles'); ?>
<style>
.stat-blue   { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
.stat-red    { background: linear-gradient(135deg, #ef4444, #b91c1c); }
.stat-green  { background: linear-gradient(135deg, #10b981, #065f46); }
.stat-purple { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
.status-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-bold text-dark">Dashboard</h5>
        <small class="text-muted"><?php echo e(now()->translatedFormat('l, d F Y')); ?></small>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-blue">
            <div class="stat-label">Piutang Aktif</div>
            <div class="stat-value">Rp <?php echo e(number_format($totalPiutangAktif/1000000, 1)); ?> jt</div>
            <div class="stat-sub"><i class="bi bi-file-text me-1"></i><?php echo e($jumlahFakturAktif); ?> faktur aktif</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-red">
            <div class="stat-label">Jatuh Tempo</div>
            <div class="stat-value">Rp <?php echo e(number_format($jatuhTempo/1000000, 1)); ?> jt</div>
            <div class="stat-sub"><i class="bi bi-clock me-1"></i><?php echo e($jumlahFakturJatuhTempo); ?> faktur mendesak</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-green">
            <div class="stat-label">Total Pembayaran</div>
            <div class="stat-value">Rp <?php echo e(number_format($totalPembayaranBulanIni/1000000, 1)); ?> jt</div>
            <div class="stat-sub">
                <i class="bi bi-arrow-<?php echo e($persenPembayaran >= 0 ? 'up' : 'down'); ?> me-1"></i>
                <?php echo e(($persenPembayaran >= 0 ? '+' : '')); ?><?php echo e($persenPembayaran); ?>% bulan ini
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-purple">
            <div class="stat-label">Pelanggan Berutang</div>
            <div class="stat-value"><?php echo e($jumlahPelangganBerutang); ?> org</div>
            <div class="stat-sub"><i class="bi bi-person-plus me-1"></i><?php echo e($pelangganBaru); ?> pelanggan baru</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Grafik Piutang Bulanan -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span class="fw-semibold">Grafik Piutang Bulanan</span>
                <span class="badge bg-light text-secondary"><?php echo e(now()->year); ?></span>
            </div>
            <div class="card-body">
                <canvas id="grafikPiutang" height="220"></canvas>
            </div>
        </div>
    </div>

    <!-- Tagihan Jatuh Tempo -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span class="fw-semibold">Tagihan Jatuh Tempo</span>
                <a href="<?php echo e(route('laporan.jatuh-tempo')); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $tagihanJatuhTempo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $hari = now()->diffInDays($t->jatuh_tempo, false);
                        if ($hari < 0)      { $label = 'Terlambat'; $cls = 'danger'; }
                        elseif ($hari == 0) { $label = 'Hari ini';  $cls = 'warning'; }
                        else               { $label = $hari.' hari lagi'; $cls = 'info'; }
                    ?>
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                        <div>
                            <div class="fw-semibold" style="font-size:14px;"><?php echo e($t->nama_konsumen); ?></div>
                            <div class="text-muted" style="font-size:12px;">
                                <?php echo e(\Carbon\Carbon::parse($t->jatuh_tempo)->format('d M Y')); ?>

                            </div>
                        </div>
                        <div class="text-end">
                            <div><span class="badge bg-<?php echo e($cls); ?>-subtle text-<?php echo e($cls); ?> rounded-pill"><?php echo e($label); ?></span></div>
                            <div class="fw-bold mt-1" style="font-size:13px;">
                                Rp <?php echo e(number_format($t->sisa_piutang, 0, ',', '.')); ?>

                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-check-circle fs-2 text-success"></i>
                        <p class="mt-2 mb-0">Tidak ada tagihan jatuh tempo</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafikPiutang').getContext('2d');
const labels = <?php echo json_encode(collect($grafikPiutang)->pluck('bulan'), 15, 512) ?>;
const data   = <?php echo json_encode(collect($grafikPiutang)->pluck('total'), 15, 512) ?>;

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total Piutang',
            data: data,
            backgroundColor: 'rgba(59, 130, 246, 0.7)',
            borderColor: '#3b82f6',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(ctx.raw);
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(v) {
                        return 'Rp ' + (v/1000000).toFixed(0) + ' jt';
                    }
                },
                grid: { color: '#f1f5f9' }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\modul_piutang\sistem_piutang\resources\views/dashboard/index.blade.php ENDPATH**/ ?>
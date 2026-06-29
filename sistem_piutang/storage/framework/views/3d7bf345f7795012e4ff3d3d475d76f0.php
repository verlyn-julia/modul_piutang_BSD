<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Grosir Sembako'); ?> - Modul Piutang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #1e2a3a;
            --sidebar-hover: #2d3f55;
            --sidebar-active: #3b82f6;
            --sidebar-width: 260px;
            --topbar-height: 60px;
            --primary: #3b82f6;
            --primary-dark: #2563eb;
        }

        body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        #sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-width); height: 100vh;
            background: var(--sidebar-bg);
            overflow-y: auto; z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-brand .brand-icon {
            width: 38px; height: 38px;
            background: var(--primary); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: white;
        }
        .sidebar-brand span { color: white; font-weight: 700; font-size: 15px; line-height: 1.2; }
        .sidebar-brand small { color: #94a3b8; font-size: 11px; }

        .sidebar-section { padding: 16px 16px 4px; color: #64748b; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }

        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 20px; color: #94a3b8;
            text-decoration: none; font-size: 13.5px;
            border-radius: 8px; margin: 2px 8px;
            transition: all 0.2s;
        }
        .sidebar-link:hover { background: var(--sidebar-hover); color: white; }
        .sidebar-link.active { background: var(--primary); color: white; }
        .sidebar-link i { width: 18px; text-align: center; font-size: 15px; }

        /* Topbar */
        #topbar {
            position: fixed; top: 0; left: var(--sidebar-width);
            right: 0; height: var(--topbar-height);
            background: white; border-bottom: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px; z-index: 999;
        }
        .topbar-title { font-weight: 600; color: #1e293b; font-size: 16px; }
        .user-info { display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--primary); color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
        }

        /* Main Content */
        #main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 24px; min-height: calc(100vh - var(--topbar-height));
        }

        /* Cards */
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .card-header { background: white; border-bottom: 1px solid #f1f5f9; border-radius: 12px 12px 0 0 !important; padding: 16px 20px; }

        /* Stats Cards */
        .stat-card { border-radius: 12px; padding: 20px; color: white; position: relative; overflow: hidden; }
        .stat-card::after { content: ''; position: absolute; right: -20px; top: -20px; width: 100px; height: 100px; border-radius: 50%; background: rgba(255,255,255,0.1); }
        .stat-card .stat-value { font-size: 22px; font-weight: 700; margin: 4px 0; }
        .stat-card .stat-label { font-size: 12px; opacity: 0.85; }
        .stat-card .stat-sub { font-size: 12px; opacity: 0.75; margin-top: 4px; }

        /* Badge status */
        .badge-belum_bayar { background: #fee2e2; color: #991b1b; }
        .badge-sebagian    { background: #fef3c7; color: #92400e; }
        .badge-lunas       { background: #dcfce7; color: #166534; }
        .badge-terlambat   { background: #fee2e2; color: #991b1b; }

        /* Table */
        .table th { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; background: #f8fafc; }
        .table td { vertical-align: middle; font-size: 13.5px; }

        /* Buttons */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }

        /* Alert */
        .alert { border: none; border-radius: 10px; font-size: 13.5px; }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #topbar { left: 0; }
            #main-content { margin-left: 0; }
        }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-cart3"></i></div>
        <div>
            <span>Grosir Sembako</span><br>
            <small>Modul Piutang</small>
        </div>
    </div>

    <div class="sidebar-section">Menu Utama</div>
    <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="sidebar-section">Master Data</div>
    <a href="<?php echo e(route('konsumen.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('konsumen.*') ? 'active' : ''); ?>">
        <i class="bi bi-people"></i> Data Konsumen
    </a>

    <div class="sidebar-section">Piutang</div>
    <a href="<?php echo e(route('piutang.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('piutang.*') ? 'active' : ''); ?>">
        <i class="bi bi-file-earmark-text"></i> Data Piutang
    </a>

    <div class="sidebar-section">Pembayaran</div>
    <a href="<?php echo e(route('pembayaran.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('pembayaran.*') ? 'active' : ''); ?>">
        <i class="bi bi-cash-stack"></i> Penerimaan Piutang
    </a>

    <div class="sidebar-section">Laporan</div>
    <a href="<?php echo e(route('laporan.piutang')); ?>" class="sidebar-link <?php echo e(request()->routeIs('laporan.piutang') ? 'active' : ''); ?>">
        <i class="bi bi-graph-up"></i> Laporan Piutang
    </a>
    <a href="<?php echo e(route('laporan.pembayaran')); ?>" class="sidebar-link <?php echo e(request()->routeIs('laporan.pembayaran') ? 'active' : ''); ?>">
        <i class="bi bi-receipt"></i> Laporan Pembayaran
    </a>
    <a href="<?php echo e(route('laporan.jatuh-tempo')); ?>" class="sidebar-link <?php echo e(request()->routeIs('laporan.jatuh-tempo') ? 'active' : ''); ?>">
        <i class="bi bi-calendar-x"></i> Laporan Jatuh Tempo
    </a>

    <div class="sidebar-section">Akun</div>
    <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
        <?php echo csrf_field(); ?>
        <button type="submit" class="sidebar-link w-100 border-0" style="background:none; text-align:left;">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</nav>

<!-- Topbar -->
<div id="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <span class="topbar-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></span>
    </div>
    <div class="dropdown">
        <div class="user-info dropdown-toggle" data-bs-toggle="dropdown">
            <div class="user-avatar"><?php echo e(strtoupper(substr(session('user_name', 'A'), 0, 1))); ?></div>
            <div class="d-none d-md-block">
                <div style="font-size:13px; font-weight:600; color:#1e293b;"><?php echo e(session('user_name', 'Admin')); ?></div>
                <div style="font-size:11px; color:#64748b;"><?php echo e(ucfirst(session('user_role', 'admin'))); ?></div>
            </div>
        </div>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><h6 class="dropdown-header"><?php echo e(session('user_name')); ?></h6></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>

<!-- Main Content -->
<div id="main-content">
    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0 ps-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
}
</script>
<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\LENOVO\Downloads\modul_piutang\sistem_piutang\resources\views/layouts/app.blade.php ENDPATH**/ ?>
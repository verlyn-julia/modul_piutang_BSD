@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('styles')
<style>
.stat-blue   { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
.stat-red    { background: linear-gradient(135deg, #ef4444, #b91c1c); }
.stat-green  { background: linear-gradient(135deg, #10b981, #065f46); }
.stat-purple { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
.status-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
</style>
@endsection

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-bold text-dark">Dashboard</h5>
        <small class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</small>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-blue">
            <div class="stat-label">Piutang Aktif</div>
            <div class="stat-value">Rp {{ number_format($totalPiutangAktif/1000000, 1) }} jt</div>
            <div class="stat-sub"><i class="bi bi-file-text me-1"></i>{{ $jumlahFakturAktif }} faktur aktif</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-red">
            <div class="stat-label">Jatuh Tempo</div>
            <div class="stat-value">Rp {{ number_format($jatuhTempo/1000000, 1) }} jt</div>
            <div class="stat-sub"><i class="bi bi-clock me-1"></i>{{ $jumlahFakturJatuhTempo }} faktur mendesak</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-green">
            <div class="stat-label">Total Pembayaran</div>
            <div class="stat-value">Rp {{ number_format($totalPembayaranBulanIni/1000000, 1) }} jt</div>
            <div class="stat-sub">
                <i class="bi bi-arrow-{{ $persenPembayaran >= 0 ? 'up' : 'down' }} me-1"></i>
                {{ ($persenPembayaran >= 0 ? '+' : '') }}{{ $persenPembayaran }}% bulan ini
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-purple">
            <div class="stat-label">Pelanggan Berutang</div>
            <div class="stat-value">{{ $jumlahPelangganBerutang }} org</div>
            <div class="stat-sub"><i class="bi bi-person-plus me-1"></i>{{ $pelangganBaru }} pelanggan baru</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Grafik Piutang Bulanan -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span class="fw-semibold">Grafik Piutang Bulanan</span>
                <span class="badge bg-light text-secondary">{{ now()->year }}</span>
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
                <a href="{{ route('laporan.jatuh-tempo') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @forelse($tagihanJatuhTempo as $t)
                    @php
                        $hari = now()->diffInDays($t->jatuh_tempo, false);
                        if ($hari < 0)      { $label = 'Terlambat'; $cls = 'danger'; }
                        elseif ($hari == 0) { $label = 'Hari ini';  $cls = 'warning'; }
                        else               { $label = $hari.' hari lagi'; $cls = 'info'; }
                    @endphp
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                        <div>
                            <div class="fw-semibold" style="font-size:14px;">{{ $t->nama_konsumen }}</div>
                            <div class="text-muted" style="font-size:12px;">
                                {{ \Carbon\Carbon::parse($t->jatuh_tempo)->format('d M Y') }}
                            </div>
                        </div>
                        <div class="text-end">
                            <div><span class="badge bg-{{ $cls }}-subtle text-{{ $cls }} rounded-pill">{{ $label }}</span></div>
                            <div class="fw-bold mt-1" style="font-size:13px;">
                                Rp {{ number_format($t->sisa_piutang, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-check-circle fs-2 text-success"></i>
                        <p class="mt-2 mb-0">Tidak ada tagihan jatuh tempo</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafikPiutang').getContext('2d');
const labels = @json(collect($grafikPiutang)->pluck('bulan'));
const data   = @json(collect($grafikPiutang)->pluck('total'));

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
@endsection

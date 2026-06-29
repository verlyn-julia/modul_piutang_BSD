@extends('layouts.app')
@section('title', 'Laporan Piutang')
@section('page-title', 'Laporan Piutang')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Laporan Piutang</h5>
        <small class="text-muted">Rekap seluruh data piutang</small>
    </div>
    <a href="{{ route('laporan.export-piutang') }}" class="btn btn-success">
        <i class="bi bi-download me-1"></i> Export CSV
    </a>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:13px;">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="belum_bayar" {{ request('status')=='belum_bayar'?'selected':'' }}>Belum Bayar</option>
                    <option value="sebagian"    {{ request('status')=='sebagian'?'selected':'' }}>Sebagian</option>
                    <option value="lunas"       {{ request('status')=='lunas'?'selected':'' }}>Lunas</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:13px;">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="{{ request('dari') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:13px;">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm">Tampilkan</button>
                <a href="{{ route('laporan.piutang') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="text-muted mb-1" style="font-size:12px;">Total Piutang</div>
            <div class="fw-bold text-primary fs-5">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="text-muted mb-1" style="font-size:12px;">Sudah Terbayar</div>
            <div class="fw-bold text-success fs-5">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="text-muted mb-1" style="font-size:12px;">Sisa Piutang</div>
            <div class="fw-bold text-danger fs-5">Rp {{ number_format($totalSisa, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-4">No</th>
                        <th>No Faktur</th>
                        <th>Konsumen</th>
                        <th>Total Piutang</th>
                        <th>Terbayar</th>
                        <th>Sisa</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($piutang as $i => $p)
                    <tr>
                        <td class="px-4">{{ $i+1 }}</td>
                        <td><a href="{{ route('piutang.show', $p->id) }}">{{ $p->no_faktur }}</a></td>
                        <td>{{ $p->nama_konsumen }}</td>
                        <td>Rp {{ number_format($p->total_piutang, 0, ',', '.') }}</td>
                        <td class="text-success">Rp {{ number_format($p->total_piutang - $p->sisa_piutang, 0, ',', '.') }}</td>
                        <td class="text-danger fw-semibold">Rp {{ number_format($p->sisa_piutang, 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') }}</td>
                        <td><span class="badge badge-{{ $p->status }} rounded-pill px-3">{{ ucfirst(str_replace('_',' ',$p->status)) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3" class="px-4 text-end">Total:</td>
                        <td>Rp {{ number_format($totalPiutang, 0, ',', '.') }}</td>
                        <td class="text-success">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</td>
                        <td class="text-danger">Rp {{ number_format($totalSisa, 0, ',', '.') }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

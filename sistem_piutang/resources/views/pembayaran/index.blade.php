@extends('layouts.app')
@section('title', 'Penerimaan Piutang')
@section('page-title', 'Penerimaan Piutang')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Penerimaan Piutang</h5>
        <small class="text-muted">Riwayat semua pembayaran piutang</small>
    </div>
    <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Input Pembayaran
    </a>
</div>

<div class="card mb-4">
    <div class="card-body d-flex align-items-center gap-4">
        <div>
            <div class="text-muted" style="font-size:12px;">Total Pembayaran Bulan Ini</div>
            <div class="fw-bold text-success fs-5">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" placeholder="Cari konsumen / no faktur..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>Cari</button>
                <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-4">No</th>
                        <th>No Faktur</th>
                        <th>Konsumen</th>
                        <th>Jumlah Bayar</th>
                        <th>Tanggal Bayar</th>
                        <th>Metode</th>
                        <th>Catatan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaran as $i => $p)
                        <tr>
                            <td class="px-4">{{ $pembayaran->firstItem() + $i }}</td>
                            <td><span class="fw-semibold">{{ $p->no_faktur }}</span></td>
                            <td>{{ $p->nama_konsumen }}</td>
                            <td class="text-success fw-semibold">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-{{ $p->metode_bayar === 'tunai' ? 'cash' : ($p->metode_bayar === 'transfer' ? 'bank' : 'file-earmark-text') }} me-1"></i>
                                    {{ ucfirst($p->metode_bayar) }}
                                </span>
                            </td>
                            <td><small class="text-muted">{{ $p->catatan ?? '-' }}</small></td>
                            <td class="text-center">
                                <form action="{{ route('pembayaran.destroy', $p->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus data pembayaran ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2"></i>
                                <p class="mt-2">Belum ada data pembayaran</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pembayaran->hasPages())
        <div class="card-footer">{{ $pembayaran->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

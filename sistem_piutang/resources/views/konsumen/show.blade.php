@extends('layouts.app')
@section('title', 'Detail Konsumen')
@section('page-title', 'Detail Konsumen')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('konsumen.index') }}" class="btn btn-outline-secondary btn-sm me-3"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h5 class="mb-0 fw-bold">{{ $konsumen->nama }}</h5>
        <small class="text-muted">Detail konsumen & riwayat piutang</small>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header fw-semibold">Informasi Konsumen</div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td class="text-muted" width="90">Nama</td><td class="fw-semibold">{{ $konsumen->nama }}</td></tr>
                    <tr><td class="text-muted">No Telp</td><td>{{ $konsumen->no_telp }}</td></tr>
                    <tr><td class="text-muted">Alamat</td><td>{{ $konsumen->alamat }}</td></tr>
                    <tr><td class="text-muted">Email</td><td>{{ $konsumen->email ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body text-center">
                <div class="text-muted" style="font-size:12px;">Total Piutang Aktif</div>
                <div class="fw-bold fs-4 text-danger">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center fw-semibold">
                Riwayat Piutang
                <a href="{{ route('piutang.create') }}" class="btn btn-sm btn-primary">+ Piutang Baru</a>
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
                        @forelse($piutangList as $p)
                        <tr>
                            <td class="px-3"><a href="{{ route('piutang.show', $p->id) }}">{{ $p->no_faktur }}</a></td>
                            <td>Rp {{ number_format($p->total_piutang, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($p->sisa_piutang, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $p->status }} rounded-pill px-2">
                                    {{ $p->status === 'belum_bayar' ? 'Belum Bayar' : ucfirst($p->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada piutang</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

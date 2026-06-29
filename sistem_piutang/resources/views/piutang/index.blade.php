@extends('layouts.app')
@section('title', 'Data Piutang')
@section('page-title', 'Data Piutang')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Data Piutang</h5>
        <small class="text-muted">Kelola seluruh data piutang konsumen</small>
    </div>
    <a href="{{ route('piutang.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Piutang
    </a>
</div>

<!-- Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="text-muted mb-1" style="font-size:12px;">Total Piutang Aktif</div>
            <div class="fw-bold text-primary fs-5">Rp {{ number_format($stats['total_aktif'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="text-muted mb-1" style="font-size:12px;">Sudah Lunas</div>
            <div class="fw-bold text-success fs-5">{{ $stats['total_lunas'] }} faktur</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="text-muted mb-1" style="font-size:12px;">Melewati Jatuh Tempo</div>
            <div class="fw-bold text-danger fs-5">{{ $stats['jatuh_tempo'] }} faktur</div>
        </div>
    </div>
</div>

<!-- Filter & Table -->
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" placeholder="Cari nama konsumen..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
                    <option value="semua">Semua Status</option>
                    <option value="belum_bayar" {{ request('status')=='belum_bayar'?'selected':'' }}>Belum Bayar</option>
                    <option value="sebagian"    {{ request('status')=='sebagian'?'selected':'' }}>Sebagian</option>
                    <option value="lunas"       {{ request('status')=='lunas'?'selected':'' }}>Lunas</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>Cari</button>
                <a href="{{ route('piutang.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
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
                        <th>Total Piutang</th>
                        <th>Sisa Piutang</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($piutang as $i => $p)
                        @php
                            $hari = now()->diffInDays($p->jatuh_tempo, false);
                            $terlambat = $hari < 0 && $p->status !== 'lunas';
                        @endphp
                        <tr class="{{ $terlambat ? 'table-danger' : '' }}">
                            <td class="px-4">{{ $piutang->firstItem() + $i }}</td>
                            <td><span class="fw-semibold">{{ $p->no_faktur }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $p->nama_konsumen }}</div>
                                <small class="text-muted">{{ $p->no_telp }}</small>
                            </td>
                            <td>Rp {{ number_format($p->total_piutang, 0, ',', '.') }}</td>
                            <td class="{{ $p->sisa_piutang > 0 ? 'text-danger fw-semibold' : 'text-success' }}">
                                Rp {{ number_format($p->sisa_piutang, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') }}
                                @if($terlambat)
                                    <br><small class="text-danger">{{ abs($hari) }} hari terlambat</small>
                                @endif
                            </td>
                            <td>
                                @if($p->status === 'lunas')
                                    <span class="badge badge-lunas rounded-pill px-3">Lunas</span>
                                @elseif($p->status === 'sebagian')
                                    <span class="badge badge-sebagian rounded-pill px-3">Sebagian</span>
                                @else
                                    <span class="badge badge-belum_bayar rounded-pill px-3">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center flex-wrap">
                                    <a href="{{ route('piutang.show', $p->id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($p->status !== 'lunas')
                                        <a href="{{ route('pembayaran.create', ['piutang_id' => $p->id]) }}" class="btn btn-sm btn-success" title="Bayar">
                                            <i class="bi bi-cash"></i>
                                        </a>
                                        <a href="{{ route('piutang.edit', $p->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    <form action="{{ route('piutang.destroy', $p->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus piutang ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2"></i>
                                <p class="mt-2">Belum ada data piutang</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($piutang->hasPages())
        <div class="card-footer">{{ $piutang->withQueryString()->links() }}</div>
    @endif
</div>

@endsection

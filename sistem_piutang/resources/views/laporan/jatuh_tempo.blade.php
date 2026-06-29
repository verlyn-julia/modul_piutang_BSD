@extends('layouts.app')
@section('title', 'Laporan Jatuh Tempo')
@section('page-title', 'Laporan Jatuh Tempo')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Laporan Jatuh Tempo</h5>
        <small class="text-muted">Daftar piutang yang mendekati atau melewati jatuh tempo</small>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label fw-semibold" style="font-size:13px;">Filter</label>
                <select name="filter" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua (≤ 7 hari)</option>
                    <option value="terlambat" {{ request('filter')=='terlambat'?'selected':'' }}>Sudah Terlambat</option>
                    <option value="hari_ini"  {{ request('filter')=='hari_ini'?'selected':'' }}>Jatuh Tempo Hari Ini</option>
                    <option value="7_hari"    {{ request('filter')=='7_hari'?'selected':'' }}>7 Hari ke Depan</option>
                </select>
            </div>
            <div class="col-auto">
                <a href="{{ route('laporan.jatuh-tempo') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body text-center">
        <div class="text-muted" style="font-size:12px;">Total Sisa Piutang</div>
        <div class="fw-bold text-danger fs-4">Rp {{ number_format($totalSisa, 0, ',', '.') }}</div>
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
                        <th>No Telp</th>
                        <th>Sisa Piutang</th>
                        <th>Jatuh Tempo</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($piutang as $i => $p)
                    @php
                        $hari = $p->sisa_hari;
                        if ($hari < 0)      { $ket = abs($hari).' hari terlambat'; $cls = 'danger'; }
                        elseif ($hari == 0) { $ket = 'Hari ini'; $cls = 'warning'; }
                        else               { $ket = $hari.' hari lagi'; $cls = 'info'; }
                    @endphp
                    <tr class="{{ $hari < 0 ? 'table-danger' : ($hari == 0 ? 'table-warning' : '') }}">
                        <td class="px-4">{{ $i+1 }}</td>
                        <td><a href="{{ route('piutang.show', $p->id) }}">{{ $p->no_faktur }}</a></td>
                        <td class="fw-semibold">{{ $p->nama_konsumen }}</td>
                        <td>{{ $p->no_telp }}</td>
                        <td class="text-danger fw-bold">Rp {{ number_format($p->sisa_piutang, 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') }}</td>
                        <td><span class="badge bg-{{ $cls }}-subtle text-{{ $cls }} rounded-pill">{{ $ket }}</span></td>
                        <td class="text-center">
                            <a href="{{ route('pembayaran.create', ['piutang_id' => $p->id]) }}" class="btn btn-sm btn-success">
                                <i class="bi bi-cash me-1"></i>Bayar
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-check-circle fs-2 text-success"></i>
                        <p class="mt-2">Tidak ada piutang jatuh tempo</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

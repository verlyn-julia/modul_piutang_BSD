@extends('layouts.app')
@section('title', 'Detail Piutang')
@section('page-title', 'Detail Piutang')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('piutang.index') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="mb-0 fw-bold">{{ $piutang->no_faktur }}</h5>
        <small class="text-muted">Detail piutang</small>
    </div>
    @if($piutang->status !== 'lunas')
        <div class="ms-auto">
            <a href="{{ route('pembayaran.create', ['piutang_id' => $piutang->id]) }}" class="btn btn-success">
                <i class="bi bi-cash me-1"></i> Input Pembayaran
            </a>
        </div>
    @endif
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header fw-semibold">Informasi Piutang</div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td class="text-muted" width="130">No Faktur</td>
                        <td class="fw-semibold">{{ $piutang->no_faktur }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Konsumen</td>
                        <td class="fw-semibold">{{ $piutang->nama_konsumen }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">No Telp</td>
                        <td>{{ $piutang->no_telp }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Alamat</td>
                        <td>{{ $piutang->alamat }}</td>
                    </tr>
                    <tr><td colspan="2"><hr class="my-2"></td></tr>
                    <tr>
                        <td class="text-muted">Total Piutang</td>
                        <td class="fw-bold">Rp {{ number_format($piutang->total_piutang, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Terbayar</td>
                        <td class="text-success fw-semibold">
                            Rp {{ number_format($piutang->total_piutang - $piutang->sisa_piutang, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Sisa Piutang</td>
                        <td class="text-danger fw-bold fs-6">Rp {{ number_format($piutang->sisa_piutang, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jatuh Tempo</td>
                        <td>{{ \Carbon\Carbon::parse($piutang->jatuh_tempo)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            @if($piutang->status === 'lunas')
                                <span class="badge badge-lunas rounded-pill px-3">Lunas</span>
                            @elseif($piutang->status === 'sebagian')
                                <span class="badge badge-sebagian rounded-pill px-3">Sebagian</span>
                            @else
                                <span class="badge badge-belum_bayar rounded-pill px-3">Belum Bayar</span>
                            @endif
                        </td>
                    </tr>
                    @if($piutang->keterangan)
                    <tr>
                        <td class="text-muted">Keterangan</td>
                        <td>{{ $piutang->keterangan }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- Progress bayar -->
        @php $persen = $piutang->total_piutang > 0 ? ($piutang->total_piutang - $piutang->sisa_piutang) / $piutang->total_piutang * 100 : 0; @endphp
        <div class="card mt-3">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted" style="font-size:13px;">Progress Pembayaran</span>
                    <span class="fw-semibold" style="font-size:13px;">{{ number_format($persen, 1) }}%</span>
                </div>
                <div class="progress" style="height:10px; border-radius:10px;">
                    <div class="progress-bar bg-success" style="width:{{ $persen }}%; border-radius:10px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header fw-semibold">Riwayat Pembayaran</div>
            <div class="card-body p-0">
                @forelse($riwayatPembayaran as $r)
                    <div class="d-flex align-items-center px-4 py-3 border-bottom">
                        <div class="me-3">
                            <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center"
                                 style="width:40px;height:40px;">
                                <i class="bi bi-cash text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="font-size:14px;">
                                Rp {{ number_format($r->jumlah_bayar, 0, ',', '.') }}
                            </div>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($r->tanggal_bayar)->format('d M Y') }} &bull;
                                {{ ucfirst($r->metode_bayar) }}
                                @if($r->catatan) &bull; {{ $r->catatan }} @endif
                            </small>
                        </div>
                        <form action="{{ route('pembayaran.destroy', $r->id) }}" method="POST"
                              onsubmit="return confirm('Hapus pembayaran ini? Sisa piutang akan dikembalikan.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-credit-card fs-2"></i>
                        <p class="mt-2">Belum ada pembayaran</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('page-title', 'Detail Pembayaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary btn-sm me-3"><i class="bi bi-arrow-left"></i></a>
            <h5 class="mb-0 fw-bold">Detail Pembayaran</h5>
        </div>
        <div class="card">
            <div class="card-body p-4">
                <table class="table table-borderless table-sm">
                    <tr><td class="text-muted" width="140">No Faktur</td><td class="fw-semibold">{{ $pembayaran->no_faktur }}</td></tr>
                    <tr><td class="text-muted">Konsumen</td><td>{{ $pembayaran->nama_konsumen }}</td></tr>
                    <tr><td class="text-muted">Total Piutang</td><td>Rp {{ number_format($pembayaran->total_piutang, 0, ',', '.') }}</td></tr>
                    <tr><td colspan="2"><hr></td></tr>
                    <tr><td class="text-muted">Jumlah Bayar</td><td class="fw-bold text-success fs-5">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td></tr>
                    <tr><td class="text-muted">Tanggal Bayar</td><td>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d F Y') }}</td></tr>
                    <tr><td class="text-muted">Metode</td><td>{{ ucfirst($pembayaran->metode_bayar) }}</td></tr>
                    <tr><td class="text-muted">Catatan</td><td>{{ $pembayaran->catatan ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

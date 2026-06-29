@extends('layouts.app')
@section('title', 'Data Konsumen')
@section('page-title', 'Data Konsumen')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Data Konsumen</h5>
        <small class="text-muted">Kelola master data konsumen</small>
    </div>
    <a href="{{ route('konsumen.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Tambah Konsumen
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-4">No</th>
                        <th>Nama</th>
                        <th>No Telp</th>
                        <th>Alamat</th>
                        <th>Total Piutang Aktif</th>
                        <th>Faktur</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($konsumen as $i => $k)
                        <tr>
                            <td class="px-4">{{ $konsumen->firstItem() + $i }}</td>
                            <td>
                                <div class="fw-semibold">{{ $k->nama }}</div>
                                @if($k->email) <small class="text-muted">{{ $k->email }}</small> @endif
                            </td>
                            <td>{{ $k->no_telp }}</td>
                            <td><small class="text-muted">{{ Str::limit($k->alamat, 40) }}</small></td>
                            <td class="{{ $k->total_piutang > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                                Rp {{ number_format($k->total_piutang ?? 0, 0, ',', '.') }}
                            </td>
                            <td><span class="badge bg-secondary rounded-pill">{{ $k->jumlah_faktur ?? 0 }}</span></td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('konsumen.show', $k->id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('konsumen.edit', $k->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('konsumen.destroy', $k->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus konsumen ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-people fs-2"></i>
                                <p class="mt-2">Belum ada data konsumen</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($konsumen->hasPages())
        <div class="card-footer">{{ $konsumen->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

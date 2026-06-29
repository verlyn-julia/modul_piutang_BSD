@extends('layouts.app')
@section('title', 'Tambah Piutang')
@section('page-title', 'Tambah Piutang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('piutang.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h5 class="mb-0 fw-bold">Tambah Piutang Baru</h5>
                <small class="text-muted">Buat data piutang konsumen baru</small>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('piutang.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Konsumen <span class="text-danger">*</span></label>
                        <select name="id_konsumen" class="form-select @error('id_konsumen') is-invalid @enderror" required>
                            <option value="">-- Pilih Konsumen --</option>
                            @foreach($konsumen as $k)
                                <option value="{{ $k->id }}" {{ old('id_konsumen') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }} - {{ $k->no_telp }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_konsumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Faktur <span class="text-danger">*</span></label>
                        <input type="text" name="no_faktur" class="form-control @error('no_faktur') is-invalid @enderror"
                               placeholder="Contoh: PIU-2026-007"
                               value="{{ old('no_faktur', 'PIU-'.date('Y').'-'.str_pad(rand(1,999), 3, '0', STR_PAD_LEFT)) }}">
                        @error('no_faktur') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Total Piutang <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="total_piutang" class="form-control @error('total_piutang') is-invalid @enderror"
                                   placeholder="0" min="1" value="{{ old('total_piutang') }}">
                            @error('total_piutang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jatuh Tempo <span class="text-danger">*</span></label>
                        <input type="date" name="jatuh_tempo" class="form-control @error('jatuh_tempo') is-invalid @enderror"
                               min="{{ now()->addDay()->format('Y-m-d') }}"
                               value="{{ old('jatuh_tempo', now()->addDays(30)->format('Y-m-d')) }}">
                        @error('jatuh_tempo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"
                                  placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Piutang
                        </button>
                        <a href="{{ route('piutang.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

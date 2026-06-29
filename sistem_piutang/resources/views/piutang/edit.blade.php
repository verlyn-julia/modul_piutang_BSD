@extends('layouts.app')
@section('title', 'Edit Piutang')
@section('page-title', 'Edit Piutang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('piutang.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h5 class="mb-0 fw-bold">Edit Piutang</h5>
                <small class="text-muted">{{ $piutang->no_faktur }}</small>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('piutang.update', $piutang->id) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">No Faktur</label>
                        <input type="text" class="form-control" value="{{ $piutang->no_faktur }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Konsumen</label>
                        <input type="text" class="form-control"
                               value="{{ DB::table('konsumen')->where('id', $piutang->id_konsumen)->value('nama') }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Total Piutang</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control"
                                   value="{{ number_format($piutang->total_piutang, 0, ',', '.') }}" disabled>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jatuh Tempo <span class="text-danger">*</span></label>
                        <input type="date" name="jatuh_tempo" class="form-control @error('jatuh_tempo') is-invalid @enderror"
                               value="{{ old('jatuh_tempo', \Carbon\Carbon::parse($piutang->jatuh_tempo)->format('Y-m-d')) }}">
                        @error('jatuh_tempo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $piutang->keterangan) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('piutang.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

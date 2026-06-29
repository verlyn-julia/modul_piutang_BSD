@extends('layouts.app')
@section('title', 'Input Pembayaran')
@section('page-title', 'Input Pembayaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h5 class="mb-0 fw-bold">Input Pembayaran Piutang</h5>
                <small class="text-muted">Catat penerimaan pembayaran</small>
            </div>
        </div>

        @if($selectedPiutang)
            <div class="alert alert-info mb-4">
                <strong>{{ $selectedPiutang->nama_konsumen }}</strong> — Faktur: {{ $selectedPiutang->no_faktur }}<br>
                Sisa Piutang: <strong>Rp {{ number_format($selectedPiutang->sisa_piutang, 0, ',', '.') }}</strong>
            </div>
        @endif

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('pembayaran.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Piutang <span class="text-danger">*</span></label>
                        <select name="id_piutang" id="piutangSelect" class="form-select @error('id_piutang') is-invalid @enderror" required>
                            <option value="">-- Pilih Piutang --</option>
                            @foreach($piutangList as $p)
                                <option value="{{ $p->id }}"
                                        data-sisa="{{ $p->sisa_piutang }}"
                                        {{ (old('id_piutang', $selectedPiutang?->id) == $p->id) ? 'selected' : '' }}>
                                    {{ $p->nama_konsumen }} — {{ $p->no_faktur }} (Sisa: Rp {{ number_format($p->sisa_piutang, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_piutang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Bayar <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="jumlah_bayar" id="jumlahBayar"
                                   class="form-control @error('jumlah_bayar') is-invalid @enderror"
                                   placeholder="0" min="1"
                                   value="{{ old('jumlah_bayar') }}">
                            @error('jumlah_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-text" id="sisaInfo"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Bayar <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_bayar" class="form-control @error('tanggal_bayar') is-invalid @enderror"
                               value="{{ old('tanggal_bayar', date('Y-m-d')) }}">
                        @error('tanggal_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="metode_bayar" class="form-select @error('metode_bayar') is-invalid @enderror">
                            <option value="tunai"    {{ old('metode_bayar') === 'tunai'    ? 'selected' : '' }}>Tunai</option>
                            <option value="transfer" {{ old('metode_bayar') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="cek"      {{ old('metode_bayar') === 'cek'      ? 'selected' : '' }}>Cek/Giro</option>
                        </select>
                        @error('metode_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2"
                                  placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-cash-stack me-1"></i> Simpan Pembayaran
                        </button>
                        <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const select = document.getElementById('piutangSelect');
const sisaInfo = document.getElementById('sisaInfo');

function updateSisa() {
    const opt = select.options[select.selectedIndex];
    const sisa = parseFloat(opt.dataset.sisa || 0);
    if (sisa > 0) {
        sisaInfo.innerHTML = `<span class="text-danger">Maks. Rp ${sisa.toLocaleString('id-ID')}</span>`;
        document.getElementById('jumlahBayar').max = sisa;
    } else {
        sisaInfo.innerHTML = '';
    }
}
select.addEventListener('change', updateSisa);
updateSisa();
</script>
@endsection

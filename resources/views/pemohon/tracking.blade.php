@extends('layouts.public')

@section('content')
<section>
    <div class="public-hero mb-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="hero-title">Tracking Antrian</div>
                <p class="hero-sub">Masukkan nomor antrian untuk melihat status penyerahan proposal.</p>
            </div>
            <div class="col-12 col-md-auto">
                <span class="badge badge-soft px-3 py-2">Layanan Tanpa Login</span>
                <a href="{{ route('login') }}" class="btn btn-outline-light ms-2">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <div class="card-elevated p-4 p-md-5">
        <form method="GET" action="{{ route('pemohon.tracking') }}" class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nomor Antrian</label>
                <input type="number" name="nomor" class="form-control" required>
                @error('nomor')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
                <div class="input-hint mt-1">Nomor tertera pada bukti antrian.</div>
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-brand w-100 py-2">
                    Cek Status
                </button>
            </div>
        </form>

        @isset($antrian)
            <div class="divider"></div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">Nama Pemohon</div>
                    <div class="fw-semibold">{{ $antrian->pemohon->nama_pemohon }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Jenis Proposal</div>
                    <div class="fw-semibold">{{ $antrian->jenis_proposal }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Tanggal Penyerahan</div>
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::parse($antrian->tanggal_penyerahan)->format('d/m/Y') }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Status</div>
                    <span class="badge px-3 py-2
                        @if($antrian->status=='menunggu') bg-secondary
                        @elseif($antrian->status=='diproses') bg-warning
                        @elseif($antrian->status=='selesai') bg-success
                        @else bg-danger
                        @endif">
                        {{ strtoupper($antrian->status) }}
                    </span>
                </div>
            </div>
        @endisset
    </div>
</section>
@endsection

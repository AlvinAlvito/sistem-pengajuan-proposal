@extends('layouts.public')

@section('content')
    <section>
        <div class="public-hero mb-4">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="hero-title">Bukti Antrian</div>
                    <p class="hero-sub">Nomor antrian dan jadwal penyerahan untuk pemohon.</p>
                </div>
                <div class="col-12 col-md-auto">
                    <span class="badge badge-soft px-3 py-2">Berhasil Terdaftar</span>
                    <a href="{{ route('login') }}" class="btn btn-outline-light ms-2">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>

        <div class="card-elevated p-4 p-md-5">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center">
                    <div class="text-muted">Nomor Antrian</div>
                    <div class="display-4 fw-bold">{{ $antrian->nomor_antrian }}</div>
                    <div class="mt-3">
                        {!! QrCode::size(170)->generate(route('pemohon.tracking', $antrian->nomor_antrian)) !!}
                        <div class="input-hint mt-2">Scan untuk cek status antrian</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Nama Pemohon</div>
                    <div class="fw-semibold mb-2">{{ $antrian->pemohon->nama_pemohon }}</div>

                    <div class="text-muted small">Jenis Proposal</div>
                    <div class="fw-semibold mb-2">{{ $antrian->jenis_proposal }}</div>

                    <div class="text-muted small">Tanggal Penyerahan</div>
                    <div class="fw-semibold mb-3">
                        {{ \Carbon\Carbon::parse($antrian->tanggal_penyerahan)->format('d/m/Y') }}
                    </div>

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

            <div class="divider"></div>
            <div class="d-flex flex-wrap gap-2 justify-content-between">
                <a href="{{ route('pemohon.form') }}" class="btn btn-outline-primary">
                    Ajukan Lagi
                </a>
                <a href="{{ route('pemohon.cetak', $antrian->id) }}" class="btn btn-brand">
                    Cetak PDF
                </a>
            </div>
        </div>
    </section>
@endsection


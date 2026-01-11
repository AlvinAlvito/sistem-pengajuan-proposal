@extends('layouts.public')

@section('content')
<section>
    <div class="public-hero mb-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="hero-title">Pengajuan Proposal</div>
                <p class="hero-sub">Isi data pemohon dan pilih tanggal penyerahan yang tersedia.</p>
            </div>
            <div class="col-12 col-md-auto">
                <span class="badge badge-soft px-3 py-2">Layanan Pemohon</span>
                <a href="{{ route('login') }}" class="btn btn-outline-light ms-2">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <div class="card-elevated p-4 p-md-5">
        <form action="{{ route('pemohon.store') }}" method="POST" class="row g-3">
            @csrf

            <div class="col-md-6">
                <label class="form-label">Nama Pemohon</label>
                <input type="text" name="nama_pemohon" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Jenis Pemohon</label>
                <select name="jenis_pemohon" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="masyarakat">Masyarakat</option>
                    <option value="lembaga">Lembaga</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Lembaga (Opsional)</label>
                <input type="text" name="nama_lembaga" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">No. HP</label>
                <input type="text" name="no_hp" class="form-control" required>
            </div>

            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Jenis Proposal</label>
                <select name="jenis_proposal" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="Penelitian">Penelitian</option>
                    <option value="Pengabdian">Pengabdian</option>
                    <option value="Kerjasama">Kerjasama</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Penyerahan</label>
                <input type="date" name="tanggal_penyerahan" class="form-control" required>
                @error('tanggal_penyerahan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
                <div class="input-hint mt-1">Pilih tanggal yang masih memiliki kuota.</div>
            </div>

            <div class="col-12">
                <div class="divider"></div>
                <button class="btn btn-brand w-100 py-2">
                    Ambil Nomor Antrian
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

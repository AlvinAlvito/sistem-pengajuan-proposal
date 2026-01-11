@extends('layouts.main')

@section('content')
<style>
    .admin-hero{
        background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
        border-radius: 18px; padding: 22px 20px; color:#fff; position:relative; overflow:hidden; margin-top:8px;
    }
    .admin-hero::after{
        content:''; position:absolute; right:-60px; top:-60px;
        width:180px; height:180px; background:rgba(255,255,255,0.15);
        filter:blur(8px); border-radius:50%;
    }
    .card{ border:1px solid #eef0f4; border-radius:16px; box-shadow:0 6px 14px rgba(20,37,63,.06); height:100%; }
    .stat-title{ color:#64748b; font-weight:700; font-size:13px; }
    .stat-value{ font-size:28px; font-weight:800; color:#0f172a; }
</style>

<section class="dashboard">
    <div class="top d-flex align-items-center justify-content-between mb-3">
        <div class="search-box d-flex align-items-center gap-2">
            <i class="uil uil-search"></i>
            <input type="text" class="form-control form-control-sm" placeholder="Cari...">
        </div>
        <img src="/images/profil.png" alt=""
             style="height:36px;width:36px;object-fit:cover;border-radius:50%;">
    </div>

    <div class="dash-content">

        {{-- HERO --}}
        <div class="admin-hero mb-4">
            <div class="row align-items-center g-3">
                <div class="col">
                    <div class="h5 mb-1">Dashboard Admin</div>
                    <div class="small">
                        Ringkasan Sistem Antrian Pengajuan Proposal
                    </div>
                </div>
                <div class="col-12 col-md-auto text-md-end">
                    <a href="{{ route('admin.antrian.index') }}" class="btn btn-light me-2">
                        <i class="uil uil-schedule"></i> Kelola Antrian
                    </a>
                </div>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="uil uil-users-alt fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Total Pemohon</div>
                        <div class="stat-value">{{ $total_pemohon }}</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="uil uil-calendar-alt fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Antrian Hari Ini</div>
                        <div class="stat-value">{{ $antrian_hari_ini }}</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="bg-secondary bg-opacity-10 text-secondary rounded-3 p-3">
                        <i class="uil uil-clock fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Menunggu</div>
                        <div class="stat-value">{{ $menunggu }}</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="uil uil-check-circle fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Selesai</div>
                        <div class="stat-value">{{ $selesai }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ANTRIAN TERBARU --}}
        <div class="mt-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="h6 mb-0">Antrian Terbaru</div>
                <a href="{{ route('admin.antrian.index') }}" class="btn btn-sm btn-primary">
                    <i class="uil uil-list-ul"></i> Lihat Semua
                </a>
            </div>

            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pemohon</th>
                                <th>Tanggal Penyerahan</th>
                                <th>No Antrian</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latest_antrian as $a)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $a->pemohon->nama_pemohon }}</td>
                                    <td>{{ \Carbon\Carbon::parse($a->tanggal_penyerahan)->format('d/m/Y') }}</td>
                                    <td class="fw-bold">{{ $a->nomor_antrian }}</td>
                                    <td>
                                        <span class="badge
                                            @if($a->status=='menunggu') bg-secondary
                                            @elseif($a->status=='diproses') bg-warning
                                            @elseif($a->status=='selesai') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ ucfirst($a->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Belum ada data antrian
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

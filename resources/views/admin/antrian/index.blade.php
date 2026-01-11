@extends('layouts.main')

@section('content')
<section class="dashboard">
    <div class="dash-content">

        <h5 class="mb-3">Data Antrian Proposal</h5>

        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pemohon</th>
                            <th>Tanggal</th>
                            <th>No Antrian</th>
                            <th>Status</th>
                            <th>Tracking</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($antrians as $a)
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
                            <td>
                                <a class="btn btn-sm btn-outline-secondary"
                                   href="{{ route('pemohon.tracking', $a->nomor_antrian) }}"
                                   target="_blank" rel="noopener">
                                    Lihat
                                </a>
                            </td>
                            <td>
                                <form method="POST"
                                      action="{{ route('admin.antrian.status',$a->id) }}">
                                    @csrf @method('PUT')
                                    <select name="status" class="form-select form-select-sm d-inline w-auto">
                                        <option value="menunggu">Menunggu</option>
                                        <option value="diproses">Diproses</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="ditolak">Ditolak</option>
                                    </select>
                                    <button class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
@endsection

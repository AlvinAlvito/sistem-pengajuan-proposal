@extends('layouts.main')

@section('content')
<section class="dashboard">
    <div class="dash-content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Pengaturan Kuota Harian</h5>
        </div>

        <div class="card p-3 mb-3">
            <form method="POST" action="{{ route('admin.kuota.store') }}" class="row g-2">
                @csrf
                <div class="col-md-4">
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <input type="number" name="maks_antrian" class="form-control"
                           placeholder="Maks Antrian" required>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary w-100">
                        <i class="uil uil-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>

        <div class="card p-3">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Maks Antrian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kuotas as $k)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($k->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $k->maks_antrian }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</section>
@endsection

@extends('layouts.main')

@section('content')
<section class="dashboard">
    <div class="dash-content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Data Pemohon Proposal</h5>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="uil uil-plus"></i> Tambah Pemohon
            </button>
        </div>

        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pemohon</th>
                            <th>Lembaga</th>
                            <th>Jenis</th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pemohons as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->nama_pemohon }}</td>
                            <td>{{ $p->nama_lembaga ?? '-' }}</td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst($p->jenis_pemohon) }}</span>
                            </td>
                            <td>{{ $p->no_hp }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#edit{{ $p->id }}">
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('admin.pemohon.destroy',$p->id) }}"
                                      class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Hapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="edit{{ $p->id }}">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('admin.pemohon.update',$p->id) }}">
                                    @csrf @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit Pemohon</h5>
                                        </div>
                                        <div class="modal-body">
                                            <input name="nama_pemohon" value="{{ $p->nama_pemohon }}" class="form-control mb-2" required>
                                            <input name="nama_lembaga" value="{{ $p->nama_lembaga }}" class="form-control mb-2">
                                            <input name="no_hp" value="{{ $p->no_hp }}" class="form-control mb-2">
                                            <select name="jenis_pemohon" class="form-control">
                                                <option value="masyarakat" {{ $p->jenis_pemohon=='masyarakat'?'selected':'' }}>Masyarakat</option>
                                                <option value="lembaga" {{ $p->jenis_pemohon=='lembaga'?'selected':'' }}>Lembaga</option>
                                            </select>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-primary">Simpan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- MODAL TAMBAH --}}
        <div class="modal fade" id="modalTambah">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('admin.pemohon.store') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Tambah Pemohon</h5>
                        </div>
                        <div class="modal-body">
                            <input name="nama_pemohon" class="form-control mb-2" placeholder="Nama Pemohon" required>
                            <input name="nama_lembaga" class="form-control mb-2" placeholder="Nama Lembaga">
                            <input name="no_hp" class="form-control mb-2" placeholder="No HP" required>
                            <select name="jenis_pemohon" class="form-control">
                                <option value="masyarakat">Masyarakat</option>
                                <option value="lembaga">Lembaga</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Testimoni</h1>

    <!-- Tampilkan pesan sukses -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form Tambah Testimoni -->
    <div class="card mb-4">
        <div class="card-header">Tambah Testimoni</div>
        <div class="card-body">
            <form action="{{ route('testimoni.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Isi Testimoni</label>
                    <textarea name="isi" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Tambah</button>
            </form>
        </div>
    </div>

    <!-- Tabel Testimoni -->
    <div class="card">
        <div class="card-header">Daftar Testimoni</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Isi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($testimonis as $testimoni)
                    <tr>
                        <td>{{ $testimoni->nama }}</td>
                        <td>{{ $testimoni->isi }}</td>
                        <td>
                            <!-- Edit Button -->
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $testimoni->id }}">Edit</button>
                            <!-- Delete Form -->
                            <form action="{{ route('testimoni.destroy', $testimoni->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $testimoni->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $testimoni->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('testimoni.update', $testimoni->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editModalLabel{{ $testimoni->id }}">Edit Testimoni</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Nama</label>
                                            <input type="text" name="nama" class="form-control" value="{{ $testimoni->nama }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Isi Testimoni</label>
                                            <textarea name="isi" class="form-control" required>{{ $testimoni->isi }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
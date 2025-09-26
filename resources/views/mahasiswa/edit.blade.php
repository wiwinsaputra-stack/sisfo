@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Edit Data Mahasiswa</h5>
    </div>
    <div class="card-body">
        <!-- Tampilkan error jika ada -->
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Form Edit -->
        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text"
                    name="nama"
                    class="form-control"
                    value="{{ old('nama', $mahasiswa->nama) }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text"
                    name="nim"
                    class="form-control"
                    value="{{ old('nim', $mahasiswa->nim) }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="prodi" class="form-label">Prodi</label>
                <input type="text"
                    name="prodi"
                    class="form-control"
                    value="{{ old('prodi', $mahasiswa->prodi) }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="tahun_angkatan" class="form-label">Tahun Angkatan</label>
                <input type="number"
                    name="tahun_angkatan"
                    class="form-control"
                    value="{{ old('tahun_angkatan', $mahasiswa->tahun_angkatan) }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input type="date"
                    name="tanggal_lahir"
                    class="form-control"
                    value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}"
                    required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5>Edit Data Dosen</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('dosen.update', $dosen->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $dosen->nama) }}" required>
            </div>

            <div class="mb-3">
                <label>NIDN</label>
                <input type="text" name="nidn" class="form-control" value="{{ old('nidn', $dosen->nidn) }}" required>
            </div>

            <div class="mb-3">
                <label>Jabatan</label>
                <select name="jabatan" class="form-control" required>
                    <option value="Dosen" {{ old('jabatan', $dosen->jabatan) == 'Dosen' ? 'selected' : '' }}>Dosen</option>
                    <option value="Lektor" {{ old('jabatan', $dosen->jabatan) == 'Lektor' ? 'selected' : '' }}>Lektor</option>
                    <option value="Guru Besar" {{ old('jabatan', $dosen->jabatan) == 'Guru Besar' ? 'selected' : '' }}>Guru Besar</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $dosen->email) }}" required>
            </div>

            <div class="mb-3">
                <label>Telepon</label>
                <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $dosen->telepon) }}" required>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
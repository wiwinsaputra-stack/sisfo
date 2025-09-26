@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5>Edit Data Mata Kuliah</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode MK</label>
                <input type="text" name="kode_mk" class="form-control"
                    value="{{ old('kode_mk', $matakuliah->kode_mk) }}" required>
            </div>

            <div class="mb-3">
                <label>Nama Mata Kuliah</label>
                <input type="text" name="nama_mk" class="form-control"
                    value="{{ old('nama_mk', $matakuliah->nama_mk) }}" required>
            </div>

            <div class="mb-3">
                <label>SKS</label>
                <input type="number" name="sks" class="form-control" min="1" max="6"
                    value="{{ old('sks', $matakuliah->sks) }}" required>
            </div>

            <div class="mb-3">
                <label>Semester</label>
                <select name="semester" class="form-control" required>
                    @for ($i = 1; $i <= 8; $i++)
                        <option value="{{ $i }}"
                        {{ old('semester', $matakuliah->semester) == $i ? 'selected' : '' }}>
                        Semester {{ $i }}
                        </option>
                        @endfor
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow p-4">
            <h4 class="mb-3 text-center">✨ Tambah Data ✨</h4>

            <form action="{{ route('ekstrakurikuler.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama Siswa</label>
                <input type="text" name="nama_siswa" class="form-control" value="{{ old('nama_siswa') }}">
                @error('nama_siswa') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>Kelas</label>
                <input type="text" name="kelas" class="form-control">
            </div>

            <div class="mb-3">
                <label>Ekskul</label>
                <select name="ekstrakurikuler" class="form-select">
                    <option>Pramuka</option>
                    <option>Olahraga</option>
                    <option>Kesenian</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Hari Latihan</label>
                <input type="text" name="hari_latihan" class="form-control">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status_keaktifan" class="form-select">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <button class="btn btn-success w-100">💾 Simpan</button>

            </form>
        </div>

    </div>
</div>

@endsection
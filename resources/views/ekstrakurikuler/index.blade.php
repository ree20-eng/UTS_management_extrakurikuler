@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('ekstrakurikuler.create') }}" class="btn btn-primary mb-3">
    + Tambah Data
</a>

<div class="card p-3 shadow">

<table class="table table-bordered table-striped">

<thead class="table-primary">
<tr>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Ekskul</th>
    <th>Hari</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($data as $d)
<tr>
    <td>{{ $d->nama_siswa }}</td>
    <td>{{ $d->kelas }}</td>
    <td>{{ $d->ekstrakurikuler }}</td>
    <td>{{ $d->hari_latihan }}</td>
    <td>
        <span class="badge bg-success">
            {{ $d->status_keaktifan }}
        </span>
    </td>
    <td>
        <a href="{{ route('ekstrakurikuler.edit',$d->id) }}" class="btn btn-warning btn-sm">
            Edit
        </a>

        <form action="{{ route('ekstrakurikuler.destroy',$d->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')

            <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">
                Hapus
            </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>

</table>

</div>

@endsection
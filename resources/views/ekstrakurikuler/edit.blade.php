@extends('layouts.app')

@section('content')

<div class="card p-4 shadow">

<form action="{{ route('ekstrakurikuler.update',$ekstrakurikuler->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama_siswa" value="{{ $ekstrakurikuler->nama_siswa }}" class="form-control mb-2">

<input type="text" name="kelas" value="{{ $ekstrakurikuler->kelas }}" class="form-control mb-2">

<button class="btn btn-primary">Update</button>

</form>

</div>

@endsection
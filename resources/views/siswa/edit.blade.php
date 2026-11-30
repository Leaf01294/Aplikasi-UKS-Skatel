@extends('layouts.app')
@section('title', 'Ubah Siswa')

@section('content')
<h3 class="judul mb-3">Ubah Siswa</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('siswa._form')
    </form>
</div></div>
@endsection

@extends('layouts.app')
@section('title', 'Tambah Siswa')

@section('content')
<h3 class="judul mb-3">Tambah Siswa</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        @include('siswa._form')
    </form>
</div></div>
@endsection

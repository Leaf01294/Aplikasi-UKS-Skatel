@extends('layouts.app')
@section('title', 'Tambah Kunjungan')

@section('content')
<h3 class="judul mb-3">Tambah Kunjungan</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('kunjungan.store') }}" method="POST">
        @csrf
        @include('kunjungan._form')
    </form>
</div></div>
@endsection

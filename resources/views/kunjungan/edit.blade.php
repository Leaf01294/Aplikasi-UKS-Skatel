@extends('layouts.app')
@section('title', 'Ubah Kunjungan')

@section('content')
<h3 class="judul mb-3">Ubah Kunjungan</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('kunjungan.update', $kunjungan->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kunjungan._form')
    </form>
</div></div>
@endsection

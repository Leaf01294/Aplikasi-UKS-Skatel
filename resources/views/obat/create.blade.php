@extends('layouts.app')
@section('title', 'Tambah Obat')

@section('content')
<h3 class="judul mb-3">Tambah Obat</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('obat.store') }}" method="POST">
        @csrf
        @include('obat._form')
    </form>
</div></div>
@endsection

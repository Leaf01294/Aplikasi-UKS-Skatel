@extends('layouts.app')
@section('title', 'Ubah Obat')

@section('content')
<h3 class="judul mb-3">Ubah Obat</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('obat.update', $obat->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('obat._form')
    </form>
</div></div>
@endsection

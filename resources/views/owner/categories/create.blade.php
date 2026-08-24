@extends('layouts.dashboard')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori')

@section('content')
<div class="panel">
    <form method="POST" action="{{ route('owner.categories.store') }}" class="row g-3">
        @csrf
        @include('owner.categories.form', ['category' => null])
        <div class="col-12"><button class="btn btn-orange" type="submit"><i data-lucide="save"></i> Simpan</button></div>
    </form>
</div>
@endsection

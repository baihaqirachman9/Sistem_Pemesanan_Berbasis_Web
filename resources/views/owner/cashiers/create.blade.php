@extends('layouts.dashboard')

@section('title', 'Tambah Kasir')
@section('page_title', 'Tambah Kasir')

@section('content')
<div class="panel">
    <form method="POST" action="{{ route('owner.cashiers.store') }}" class="row g-3">
        @csrf
        @include('owner.cashiers.form', ['cashier' => null])
        <div class="col-12"><button class="btn btn-orange" type="submit"><i data-lucide="save"></i> Simpan</button></div>
    </form>
</div>
@endsection

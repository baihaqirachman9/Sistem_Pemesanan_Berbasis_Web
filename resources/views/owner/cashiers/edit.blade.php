@extends('layouts.dashboard')

@section('title', 'Edit Kasir')
@section('page_title', 'Edit Kasir')

@section('content')
<div class="panel">
    <form method="POST" action="{{ route('owner.cashiers.update', $cashier) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('owner.cashiers.form', ['cashier' => $cashier])
        <div class="col-12"><button class="btn btn-orange" type="submit"><i data-lucide="save"></i> Update</button></div>
    </form>
</div>
@endsection

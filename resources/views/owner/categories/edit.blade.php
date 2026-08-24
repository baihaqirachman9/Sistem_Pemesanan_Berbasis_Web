@extends('layouts.dashboard')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')
<div class="panel">
    <form method="POST" action="{{ route('owner.categories.update', $category) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('owner.categories.form', ['category' => $category])
        <div class="col-12"><button class="btn btn-orange" type="submit"><i data-lucide="save"></i> Update</button></div>
    </form>
</div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Activity Log')
@section('page_title', 'Activity Log')

@section('content')
<div class="panel mb-3">
    <form class="row g-2" method="GET">
        <div class="col-md-5"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari aktivitas"></div>
        <div class="col-md-4">
            <select class="form-select" name="role">
                <option value="">Semua role</option>
                @foreach(['owner', 'cashier', 'customer'] as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-orange w-100"><i data-lucide="search"></i> Cari</button></div>
    </form>
</div>
<div class="panel">
    <div class="timeline">
        @forelse($logs as $log)
            <div class="timeline-item">
                <div class="d-flex justify-content-between gap-3">
                    <strong>{{ $log->action }}</strong>
                    <span class="badge text-bg-light">{{ $log->role ?: '-' }}</span>
                </div>
                <p>{{ $log->description }}</p>
                <span>{{ $log->user?->name ?: 'System' }} | {{ $log->created_at->format('d M Y H:i') }}</span>
            </div>
        @empty
            <div class="empty-state">Belum ada aktivitas.</div>
        @endforelse
    </div>
    {{ $logs->links() }}
</div>
@endsection

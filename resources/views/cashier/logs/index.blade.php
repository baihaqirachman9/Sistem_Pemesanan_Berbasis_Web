@extends('layouts.dashboard')

@section('title', 'Activity Log Kasir')
@section('page_title', 'Activity Log Kasir')

@section('content')
<div class="panel">
    <div class="timeline">
        @forelse($logs as $log)
            <div class="timeline-item">
                <strong>{{ $log->action }}</strong>
                <p>{{ $log->description }}</p>
                <span>{{ $log->created_at->format('d M Y H:i') }}</span>
            </div>
        @empty
            <div class="empty-state">Belum ada aktivitas.</div>
        @endforelse
    </div>
    {{ $logs->links() }}
</div>
@endsection

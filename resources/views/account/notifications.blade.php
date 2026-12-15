@extends('account.workspace')
@section('title', 'Notifications')
@section('dashboard')
<div class="account-heading"><h1>Notifications</h1></div>
@forelse($notifications as $notification)
<article class="plan"><div><h3>{{ $notification->title }}</h3><p>{{ $notification->message }}</p><p>{{ $notification->created_at->format('d M Y, h:i A') }}</p></div><span class="badge">{{ str_replace('_',' ',$notification->type) }}</span></article>
@empty<div class="plan">No notifications yet.</div>
@endforelse
@if($notifications->hasPages())
    <nav aria-label="Page navigation">
        @if($notifications->previousPageUrl())<a href="{{ $notifications->previousPageUrl() }}">← Previous</a>@endif
        @if($notifications->nextPageUrl())<a href="{{ $notifications->nextPageUrl() }}">Next →</a>@endif
    </nav>
@endif
@endsection

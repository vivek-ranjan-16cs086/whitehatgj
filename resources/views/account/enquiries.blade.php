@extends('account.workspace')
@section('title', 'My enquiries')
@section('dashboard')
<div class="account-heading"><h1>My enquiries</h1></div>
@forelse($enquiries as $enquiry)
<article class="plan"><div><h3>{{ $enquiry->scheme?->name ?? 'General scheme enquiry' }}</h3><p>{{ $enquiry->created_at->format('d M Y') }} · {{ $enquiry->message }}</p></div><span class="badge">{{ ucfirst($enquiry->status) }}</span></article>
@empty<div class="plan">No enquiries submitted yet. Explore plans to ask a question.</div>
@endforelse
@endsection

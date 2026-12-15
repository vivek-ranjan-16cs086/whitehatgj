@extends('layouts.admin')
@section('page-title', $caption)
@section('content')
@if(session('cash_receipt_id'))
    <p><a class="button" href="{{ route('admin.payments.receipt', session('cash_receipt_id')) }}">View / print cash receipt</a></p>
@endif
@push('list-filters')
    <label>Status<select name="status"><option value="">All</option><option value="paid" @selected(request('status')==='paid')>Paid</option><option value="pending" @selected(request('status')==='pending')>Pending</option><option value="failed" @selected(request('status')==='failed')>Failed</option></select></label>
    <label>Mode<select name="mode"><option value="">All</option><option value="cash" @selected(request('mode')==='cash')>Cash</option><option value="online" @selected(request('mode')==='online')>Online</option></select></label>
    <label>From<input name="from" type="date" value="{{ request('from') }}"></label>
    <label>To<input name="to" type="date" value="{{ request('to') }}"></label>
@endpush
@include('admin.list-table')
@endsection

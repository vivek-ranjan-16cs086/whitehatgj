@extends('layouts.admin')
@section('page-title', $caption)
@section('content')
@push('list-filters')
        <label>Customer<input type="search" name="customer" value="{{ $filters['customer'] ?? '' }}" placeholder="Name or mobile number"></label>
        <label>Plan
            <select name="scheme">
                <option value="">All plans</option>
                @foreach ($schemes as $scheme)
                    <option value="{{ $scheme->id }}" @selected(($filters['scheme'] ?? null) == $scheme->id)>{{ $scheme->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Status
            <select name="status">
                <option value="">All statuses</option>
                <option value="outstanding" @selected(request('status')==='outstanding')>Outstanding</option>
                @foreach (['upcoming', 'due', 'overdue', 'paid'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? null) === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </label>
        <label>Payment mode
            <select name="mode">
                <option value="">All modes</option>
                <option value="cash" @selected(($filters['mode'] ?? null) === 'cash')>Cash</option>
                <option value="online" @selected(($filters['mode'] ?? null) === 'online')>Online</option>
            </select>
        </label>
        <label>Due from<input type="date" name="from" value="{{ $filters['from'] ?? '' }}"></label>
        <label>Due through<input type="date" name="to" value="{{ $filters['to'] ?? '' }}"></label>
@endpush
@include('admin.list-table')
@endsection

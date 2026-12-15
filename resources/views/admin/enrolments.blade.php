@extends('layouts.admin')
@section('page-title', $caption)
@section('content')
@push('list-filters')
    <label>Status<select name="status">
        <option value="">All</option>
        @foreach(['pending','active','completed'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select></label>
@endpush
@include('admin.list-table')
@endsection

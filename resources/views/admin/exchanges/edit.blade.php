@extends('layouts.admin')
@section('page-title', 'Edit exchange enquiry')
@section('content')
<section class="panel record-editor">
    <h2>{{ $exchange->name }} · {{ $exchange->phone }} · {{ ucfirst($exchange->metal) }}</h2>
    <form method="post" action="{{ route('admin.exchanges.update',$exchange) }}" class="form-stack">@csrf @method('PATCH')
        <label>Status<select name="status"><option value="new" @selected(old('status', $exchange->status)==='new')>New</option><option value="contacted" @selected(old('status', $exchange->status)==='contacted')>Contacted</option><option value="assessed" @selected(old('status', $exchange->status)==='assessed')>Assessed</option><option value="closed" @selected(old('status', $exchange->status)==='closed')>Closed</option></select></label>
        <label>Staff remarks<input name="staff_remarks" value="{{ old('staff_remarks', $exchange->staff_remarks) }}" placeholder="Staff remarks"></label>
        <label>Final value ₹<input name="final_valuation" type="number" min="0" step="0.01" value="{{ old('final_valuation', $exchange->final_valuation) }}" placeholder="Final value ₹"></label><button class="mini-button">Update</button>
    </form>
    <form method="get" action="{{ route('admin.exchanges.index') }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

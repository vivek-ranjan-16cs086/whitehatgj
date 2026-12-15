@extends('layouts.admin')
@section('page-title', 'Dashboard Page')
@section('content')
<div class="admin-section-links">
    <a class="button" href="{{ route('admin.payments.add') }}">+ Record cash payment</a>
</div>
@include('admin.activities')
<div class="admin-stats">@foreach(['Customers'=>'customers','Plans'=>'schemes','Active enrollments'=>'active','Due installments'=>'pending','Collections'=>'collections','New enquiries'=>'enquiries'] as $label=>$key)<div class="panel admin-stat"><small>{{ $label }}</small><b>{{ $key==='collections' ? '₹'.number_format((float)$stats[$key],2) : $stats[$key] }}</b></div>@endforeach</div>
<div class="admin-section-links admin-section">
    <form method="get" action="{{ route('admin.enrolments.index') }}">
        <input type="hidden" name="status" value="pending">
        <button class="button">Enrollment requests</button>
    </form>
    <form method="get" action="{{ route('admin.installments.index') }}">
        <input type="hidden" name="to" value="{{ today()->toDateString() }}">
        <input type="hidden" name="status" value="outstanding">
        <button class="button">Due installments · cash collection</button>
    </form>
</div>
@endsection

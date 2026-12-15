@extends('layouts.admin')
@section('page-title', 'Edit offer')
@section('content')
<section class="panel record-editor">
    <form class="form-grid" method="post" action="{{ route('admin.offers.update', $offer) }}">
        @csrf
        @method('PUT')
        @include('admin.offers.fields')
        <div class="full-field"><button class="button">Save changes</button></div>
    </form>
    <form method="get" action="{{ route('admin.offers.index') }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

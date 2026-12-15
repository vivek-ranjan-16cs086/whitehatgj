@extends('layouts.admin')
@section('page-title', 'Create offer')
@section('content')
<section class="panel record-editor">
    <form class="form-grid" method="post" action="{{ route('admin.offers.store') }}">
        @csrf
        @include('admin.offers.fields')
        <div class="full-field"><button class="button">Create offer</button></div>
    </form>
    <form method="get" action="{{ route('admin.offers.index') }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

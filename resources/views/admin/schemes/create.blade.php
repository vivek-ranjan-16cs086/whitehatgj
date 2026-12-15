@extends('layouts.admin')
@section('page-title', 'Create savings plan')
@section('content')
<section class="panel record-editor">
    <form class="form-grid" method="post" action="{{ route('admin.schemes.store') }}">
        @csrf
        @include('admin.schemes.fields')
        <div class="full-field"><button class="button">Create savings plan</button></div>
    </form>
    <form method="get" action="{{ route('admin.schemes.index') }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

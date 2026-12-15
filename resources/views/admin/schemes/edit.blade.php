@extends('layouts.admin')
@section('page-title', 'Edit savings plan')
@section('content')
<section class="panel record-editor">
    <form class="form-grid" method="post" action="{{ route('admin.schemes.update', $scheme) }}">
        @csrf
        @method('PUT')
        @include('admin.schemes.fields')
        <div class="full-field"><button class="button">Save changes</button></div>
    </form>
    <form method="get" action="{{ route('admin.schemes.index') }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

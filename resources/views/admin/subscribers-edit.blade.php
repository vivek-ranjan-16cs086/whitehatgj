@extends('layouts.admin')
@section('page-title', 'Edit subscriber')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.subscribers.update', $record->id) }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Email<input name="email" type="email" required value="{{ old('email', $record?->email) }}"></label>
        <label class="check-label"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $record?->is_active ?? true))> Active</label>
        <button class="button">Save changes</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

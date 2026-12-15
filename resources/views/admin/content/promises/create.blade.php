@extends('layouts.admin')
@section('page-title', 'Create trust promise')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.promises.store') }}" class="form-stack">@csrf
        <label>Icon / symbol<input name="icon" maxlength="20" placeholder="✦"></label>
        <label>Title<input name="title" required></label>
        <label>Description<textarea name="description" rows="2"></textarea></label>
        <label>Display order<input name="sort_order" type="number" min="0" value="0"></label>
        <label class="check-label"><input type="checkbox" name="is_active" checked> Publish</label><button class="button button-dark">Add promise</button>
    </form>
    <form method="get" action="{{ route("admin.promises.index") }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

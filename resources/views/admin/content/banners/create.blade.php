@extends('layouts.admin')
@section('page-title', 'Create hero slide')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="form-stack">@csrf
        <label>Small heading<input name="eyebrow"></label>
        <label>Title<input name="title" required></label>
        <label>Description<textarea name="subtitle" rows="2"></textarea></label>
        <label>Banner image<input type="file" name="image" accept="image/*" required></label>
        <label>Button label<input name="button_label"></label>
        <label>Button link<input name="button_url" placeholder="/jewellery or /schemes"></label>
        <label>Slide order<input name="sort_order" type="number" min="0" value="0"></label>
        <label class="check-label"><input type="checkbox" name="is_active" checked> Publish slide</label><button class="button button-dark">Add slide</button>
    </form>
    <form method="get" action="{{ route("admin.banners.index") }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

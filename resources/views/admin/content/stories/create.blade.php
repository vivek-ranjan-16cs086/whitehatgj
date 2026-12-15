@extends('layouts.admin')
@section('page-title', 'Create customer story')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.stories.store') }}" class="form-stack">@csrf
        <label>Customer name<input name="customer_name" required></label>
        <label>Quote<textarea name="quote" rows="3" required></textarea></label>
        <label>Rating<select name="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select></label>
        <label>City / area<input name="location"></label>
        <label>Display order<input name="sort_order" type="number" min="0" value="0"></label>
        <label class="check-label"><input type="checkbox" name="is_active" checked> Publish</label><button class="button button-dark">Add story</button>
    </form>
    <form method="get" action="{{ route("admin.stories.index") }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

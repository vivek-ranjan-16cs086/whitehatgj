@extends('layouts.admin')
@section('page-title', 'Add exchange enquiry')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.exchanges.store') }}" class="form-stack" enctype="multipart/form-data">
        @csrf
        <label>Name<input name="name" required value="{{ old('name', $record?->name) }}"></label>
        <label>Mobile number<input name="phone" type="tel" required value="{{ old('phone', $record?->phone) }}"></label>
        <label>Metal<select name="metal"><option value="gold">Gold</option><option value="silver" @selected(old('metal') === 'silver')>Silver</option></select></label>
        <label>Estimated weight (g)<input name="estimated_weight" type="number" min="0" step=".001" value="{{ old('estimated_weight', $record?->estimated_weight) }}"></label>
        <label>Purity<input name="purity"  value="{{ old('purity', $record?->purity) }}"></label>
        <label>Photo<input type="file" name="image" accept="image/*"></label>
        <button class="button">Add exchange enquiry</button>
    </form>
    <form method="get" action="{{ $listUrl }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

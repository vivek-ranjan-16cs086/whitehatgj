@extends('layouts.admin')
@section('page-title', 'Edit showroom')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.locations.update',$location) }}" class="form-grid">@csrf @method('PUT')
        <label>Location name<input name="name" value="{{ $location->name }}" required></label>
        <label>City<input name="city" value="{{ $location->city }}"></label>
        <label class="full-field">Address<input name="address" value="{{ $location->address }}" required></label>
        <label>State<input name="state" value="{{ $location->state }}"></label>
        <label>PIN code<input name="pincode" value="{{ $location->pincode }}"></label>
        <label>Phone<input name="phone" value="{{ $location->phone }}"></label>
        <label>WhatsApp<input name="whatsapp" value="{{ $location->whatsapp }}"></label>
        <label>Opening hours<input name="hours" value="{{ $location->hours }}"></label>
        <label>Map link<input name="map_url" type="url" value="{{ $location->map_url }}"></label>
        <label>Display order<input name="sort_order" type="number" min="0" value="{{ $location->sort_order }}"></label>
        <label class="check-label"><input type="checkbox" name="is_active" @checked($location->is_active)> Visible on store locator</label><div class="full-field"><button class="mini-button">Save showroom</button></div>
    </form>
    <form method="get" action="{{ route("admin.locations.index") }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

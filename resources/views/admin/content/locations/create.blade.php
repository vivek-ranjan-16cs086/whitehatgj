@extends('layouts.admin')
@section('page-title', 'Create showroom')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.locations.store') }}" class="form-grid">@csrf
        <label>Location name<input name="name" required></label>
        <label>City<input name="city"></label>
        <label class="full-field">Address<input name="address" required></label>
        <label>State<input name="state"></label>
        <label>PIN code<input name="pincode"></label>
        <label>Phone<input name="phone"></label>
        <label>WhatsApp<input name="whatsapp"></label>
        <label>Opening hours<input name="hours" placeholder="10:00 AM - 08:00 PM"></label>
        <label>Map link<input name="map_url" type="url" placeholder="https://maps.google.com/..."></label>
        <label>Display order<input name="sort_order" type="number" min="0" value="0"></label>
        <label class="check-label"><input type="checkbox" name="is_active" checked> Show on store locator</label><div class="full-field"><button class="button button-dark">Add showroom</button></div>
    </form>
    <form method="get" action="{{ route("admin.locations.index") }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

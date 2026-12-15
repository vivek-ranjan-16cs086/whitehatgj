@extends('layouts.admin')
@section('page-title', 'Edit store information')
@section('content')
<section class="panel record-editor">
    <form method="post" action="{{ route('admin.content.settings.update') }}" enctype="multipart/form-data" class="form-grid">@csrf @method('PUT')
@foreach(['brand_name'=>'Brand name','tagline'=>'Tagline','store_phone'=>'Phone number','store_whatsapp'=>'WhatsApp number','store_email'=>'Email','store_address'=>'Store address','store_hours'=>'Opening hours','gold_rate_22k'=>'22K gold rate (₹/g)','gold_rate_updated_at'=>'Gold rate note','footer_note'=>'Footer note','app_promo_title'=>'Savings app / scheme title','app_promo_text'=>'Savings app / scheme description','app_promo_url'=>'App download or scheme URL'] as $key=>$label)
        <label class="{{ in_array($key,['store_address','footer_note','app_promo_text'])?'full-field':'' }}">{{ $label }}@if(in_array($key,['store_address','footer_note','app_promo_text']))<textarea name="{{ $key }}" rows="2">{{ old($key,$settings[$key]??'') }}</textarea>@else<input name="{{ $key }}" value="{{ old($key,$settings[$key]??'') }}" {{ $key==='brand_name'?'required':'' }}>@endif</label>@endforeach

        <label class="full-field">Brand logo image<input type="file" name="brand_logo" accept="image/*"></label><div class="full-field"><button class="button button-dark">Save store information <span>↗</span></button></div>
    </form>
    <form method="get" action="{{ route('admin.content') }}"><button class="mini-button">Back to list</button></form>
</section>
@endsection

@extends('layout')
@section('title','Menu Settings')
@section('actions')
<button type="submit" form="settings-form" class="btn btn-primary btn-sm">Save settings</button>
@endsection
@section('content')
<form id="settings-form" class="settings-grid" data-editor method="post" enctype="multipart/form-data">@csrf
<div class="form-grid"><section class="panel"><div class="panel-header"><h2 class="panel-title">Ordering</h2></div><div class="panel-body form-grid">
<label class="checkbox-row"><input type="hidden" name="whatsapp_enabled" value="0"><input type="checkbox" name="whatsapp_enabled" value="1" @checked(old('whatsapp_enabled',$settings['whatsapp_enabled']??false))> Enable WhatsApp orders</label>
@if(!$ready)<div class="alert alert-warn">No active location has a WhatsApp number. Checkout will remain hidden.</div>@endif
<a class="text-sm" href="{{ url('admin/branches') }}">Manage branch destinations →</a></div></section>
<section class="panel"><div class="panel-header"><h2 class="panel-title">Brand Logos</h2></div><div class="panel-body form-grid">
@foreach(['logo_en'=>'English logo','logo_ar'=>'Arabic logo'] as $key=>$caption)
@include('shared.upload',['path'=>$settings[$key]??null,'limit'=>3072,'pixels'=>5000])
@endforeach
</div></section></div>
<div class="form-grid"><section class="panel"><div class="panel-header"><h2 class="panel-title">Stored Business Details</h2></div>
<div class="panel-body form-grid"><p class="alert alert-info">Public Contact is disabled. These details stay in the admin panel.</p>
@include('translations',['fields'=>['address']])
<div class="form-row-2">
<label class="field"><span class="field-label">Email</span><input class="input" name="email" type="email" maxlength="200" value="{{ old('email',$settings['email']??'') }}"></label>
<label class="field"><span class="field-label">Phone</span><input class="input" name="phone" type="tel" maxlength="40" value="{{ old('phone',$settings['phone']??'') }}"></label></div></div></section></div>
</form>
@php($banners=\App\Models\Setting::banners($settings))
<section class="panel" id="banners">
<div class="panel-header"><h2 class="panel-title">Menu banners · {{ count($banners) }}</h2></div>
<div class="panel-body form-grid">
<p class="field-help">Shown in this order in both languages. Banner changes save immediately. Save other settings first.</p>
<form method="post" action="{{ url('admin/settings/banners') }}" enctype="multipart/form-data" class="banner-row">@csrf
<input type="hidden" name="revision" value="{{ hash('sha256',json_encode($banners)) }}">
<input type="file" aria-label="Choose banners" name="files[]" accept="image/png,image/jpeg,image/webp" multiple required>
<button class="btn btn-primary" name="action" value="add">Add banners</button>
</form>
@foreach($banners as $i=>$path)
<form method="post" action="{{ url('admin/settings/banners') }}" class="banner-row">@csrf
<input type="hidden" name="position" value="{{ $i }}">
<input type="hidden" name="revision" value="{{ hash('sha256',json_encode($banners)) }}">
<b>{{ $i+1 }}</b><img loading="lazy" src="{{ asset('storage/'.$path) }}" alt="Banner {{ $i+1 }}">
<button class="btn" name="action" value="up" aria-label="Move up" @disabled($loop->first)>↑</button>
<button class="btn" name="action" value="down" aria-label="Move down" @disabled($loop->last)>↓</button>
<button class="btn btn-danger" name="action" value="remove">Remove</button>
</form>
@endforeach
</div></section>
@endsection

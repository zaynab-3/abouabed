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
<div class="form-grid"><section class="panel"><div class="panel-header"><h2 class="panel-title">About Story Override</h2></div>
<div class="panel-body form-grid"><p class="alert alert-info">Leave blank to use the original story. The headline, vision, mission and brand pillars stay unchanged.</p>
@include('translations',['fields'=>['about']])</div></section>
<section class="panel"><div class="panel-header"><h2 class="panel-title">Stored Business Details</h2></div>
<div class="panel-body form-grid"><p class="alert alert-info">Public Contact is disabled. These details stay in the admin panel.</p>
@include('translations',['fields'=>['address']])
<div class="form-row-2">
<label class="field"><span class="field-label">Email</span><input class="input" name="email" type="email" maxlength="200" value="{{ old('email',$settings['email']??'') }}"></label>
<label class="field"><span class="field-label">Phone</span><input class="input" name="phone" type="tel" maxlength="40" value="{{ old('phone',$settings['phone']??'') }}"></label></div></div></section></div>
<section class="panel" style="grid-column:1/-1">
<div class="panel-header"><h2 class="panel-title">Menu banners</h2></div>
<div class="panel-body form-grid">
<p class="field-help">Shown above the categories in both languages. Use wide images. Empty slots stay hidden.</p>
@foreach([1,2,3] as $slot)
@include('shared.upload',['key'=>'banner_'.$slot,'caption'=>'Banner '.$slot,'path'=>$settings['banner_'.$slot]??null,'limit'=>3072,'pixels'=>5000])
@endforeach
</div></section>
</form>
@endsection

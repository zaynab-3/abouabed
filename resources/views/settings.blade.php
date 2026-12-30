@extends('layout')
@section('content')
<h1>Menu settings</h1>
<form method="post" enctype="multipart/form-data" class="panel">@csrf
<fieldset><legend>Ordering</legend>
<label><input type="checkbox" name="whatsapp_enabled" value="1" @checked(old('whatsapp_enabled',$settings['whatsapp_enabled']??false))> Enable WhatsApp orders</label>
<small>Off by default. Only locations with a saved WhatsApp number can receive orders. <a href="{{ url('admin/branches') }}">Set number in Branches</a></small></fieldset>
@include('translations',['fields'=>['about','address']])
<label>Email<input type="email" name="email" value="{{ old('email',$settings['email']??'') }}"></label>
<label>Phone<input name="phone" value="{{ old('phone',$settings['phone']??'') }}"></label>
@foreach(['logo_en','logo_ar'] as $key)
<label>{{ Str::headline($key) }}<input type="file" name="{{ $key }}" accept=".png,.jpg,.jpeg,.webp"></label>
@if($settings[$key]??null)<label><img src="{{ asset('storage/'.$settings[$key]) }}" alt=""><input type="checkbox" name="remove_{{ $key }}" value="1"> Remove</label>@endif
@endforeach
<button>Save</button></form>
@endsection

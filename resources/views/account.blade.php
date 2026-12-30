@extends('layout')
@section('content')
@php
$mode=request()->route()->getName();
$title=match($mode){'profile'=>'Profile','login'=>'Sign in','password.request'=>'Forgot password','password.reset'=>'Reset password'};
@endphp
<h1>{{ $title }}</h1>
<form class="panel" method="post" action="{{ $mode==='password.reset'?url('reset-password'):url()->current() }}">@csrf
@if($mode==='profile')<label>Name<input name="name" value="{{ old('name',auth()->user()->name) }}" required></label>
<label>Current password<input name="current_password" type="password" required></label>@endif
@if($mode==='password.reset')<input type="hidden" name="token" value="{{ request()->route('token') }}">@endif
<label>Email<input type="email" name="email" value="{{ old('email',auth()->user()?->email??request()->query('email')) }}" required></label>
@if($mode!=='password.request')
<label>{{ $mode==='profile'?'New password (optional)':'Password' }}<input type="password" name="password" @required($mode!=='profile')></label>
@if($mode!=='login')<label>Confirm password<input type="password" name="password_confirmation"></label>@endif
@endif
<button>{{ $mode==='profile'?'Save':$title }}</button>
@if($mode==='login' && config('mail.default')!=='array')<a href="{{ route('password.request') }}">Forgot password?</a>@endif
</form>
@endsection

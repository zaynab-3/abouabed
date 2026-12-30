@extends('auth.layout')
@section('title','Staff Sign In')
@section('content')
<form method="post" class="form-grid" action="{{ url('login') }}">@csrf
<label class="field"><span class="field-label">Email *</span><input type="email" name="email" class="input" required autocomplete="username" value="{{ old('email',auth()->user()?->email??request()->query('email')) }}"></label><div class="field"><label class="field-label" for="password">Password</label>
<div class="password-wrap"><input id="password" class="input" type="password" name="password" autocomplete="current-password"  required><button type="button" class="password-toggle">Show</button></div></div><button class="btn btn-primary">Sign in</button></form>@if(config('mail.default')!=='array')<a href="{{ route('password.request') }}">Forgot password?</a>@endif
@endsection

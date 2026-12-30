@extends('auth.layout')
@section('title','Set New Password')
@section('content')
<form method="post" class="form-grid" action="{{ url('reset-password') }}">@csrf
<input type="hidden" name="token" value="{{ request()->route('token') }}"><label class="field"><span class="field-label">Email *</span><input type="email" name="email" class="input" required autocomplete="username" value="{{ old('email',auth()->user()?->email??request()->query('email')) }}"></label><small class="field-help">Use 12–72 characters for a new password.</small><div class="field"><label class="field-label" for="password">New password</label>
<div class="password-wrap"><input id="password" class="input" type="password" name="password" autocomplete="new-password" minlength="12" maxlength="72" required><button type="button" class="password-toggle">Show</button></div></div><div class="field"><label class="field-label" for="password_confirmation">Confirm password</label>
<div class="password-wrap"><input id="password_confirmation" class="input" type="password" name="password_confirmation" autocomplete="new-password" minlength="12" maxlength="72" required><button type="button" class="password-toggle">Show</button></div></div><button class="btn btn-primary">Reset password</button></form><a href="{{ route('login') }}">Return to sign in</a>
@endsection

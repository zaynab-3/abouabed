@extends('layout')
@section('title','My Profile')
@section('content')
<div class="panel narrow"><div class="panel-header"><h2 class="panel-title">Account details</h2></div>
<form class="panel-body form-grid" method="post" data-editor>@csrf
<label class="field"><span class="field-label">Name *</span><input class="input" name="name" required maxlength="100" value="{{ old('name',auth()->user()->name) }}"></label><label class="field"><span class="field-label">Email *</span><input type="email" name="email" class="input" required autocomplete="username" value="{{ old('email',auth()->user()?->email??request()->query('email')) }}"></label><div class="field"><label class="field-label" for="current_password">Current password *</label>
<div class="password-wrap"><input id="current_password" class="input" type="password" name="current_password" autocomplete="current-password"  required><button type="button" class="password-toggle">Show</button></div></div><small class="field-help">Use 12–72 characters for a new password.</small><div class="field"><label class="field-label" for="password">New password (optional)</label>
<div class="password-wrap"><input id="password" class="input" type="password" name="password" autocomplete="new-password" minlength="12" maxlength="72" ><button type="button" class="password-toggle">Show</button></div></div><div class="field"><label class="field-label" for="password_confirmation">Confirm password</label>
<div class="password-wrap"><input id="password_confirmation" class="input" type="password" name="password_confirmation" autocomplete="new-password" minlength="12" maxlength="72" ><button type="button" class="password-toggle">Show</button></div></div><div class="editor-actions"><a class="btn" href="{{ route('admin') }}">Cancel</a><button class="btn btn-primary">Save profile</button></div></form></div>
@endsection

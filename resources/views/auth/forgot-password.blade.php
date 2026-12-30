@extends('auth.layout')
@section('title','Forgot Password')
@section('content')
<form method="post" class="form-grid" action="{{ url('forgot-password') }}">@csrf
<label class="field"><span class="field-label">Email *</span><input type="email" name="email" class="input" required autocomplete="username" value="{{ old('email',auth()->user()?->email??request()->query('email')) }}"></label><button class="btn btn-primary">Send reset link</button></form><a href="{{ route('login') }}">Return to sign in</a>
@endsection

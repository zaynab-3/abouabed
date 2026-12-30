@extends('auth.layout')
@section('title','Session expired')
@section('content')
<p>Your session has timed out. Reopen the page to continue.</p><a class="btn btn-primary" href="{{ auth()->check()?route('admin'):route('login') }}">Continue</a>
@endsection

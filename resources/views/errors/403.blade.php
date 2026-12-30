@extends('auth.layout')
@section('title','Access restricted')
@section('content')
<p>Your role does not have access to this page.</p><a class="btn btn-primary" href="{{ auth()->check()?route('admin'):route('login') }}">Continue</a>
@endsection

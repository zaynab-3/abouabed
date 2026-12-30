@extends('layout')
@section('content')
<h1>Dashboard</h1>
<section><h2>Menu</h2>{{ $items }} items · {{ $branches }} branches</section>
@if(in_array(auth()->user()->role,['owner','ops_admin']))
<section><h2>Inbox</h2>{{ $orders }} orders · {{ $messages }} messages</section>
@endif
@endsection

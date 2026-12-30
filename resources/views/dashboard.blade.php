@extends('layout')
@php($catalogAccess=in_array(auth()->user()->role,['owner','content_admin']))
@php($inboxAccess=in_array(auth()->user()->role,['owner','ops_admin']))
@section('title','Dashboard')
@section('content')
<div class="stat-grid">
@foreach($stats as $key=>[$label,$total,$hint])
@php($canOpen=$catalogAccess || in_array($key,['orders','messages']))
<a class="stat-card" @if($canOpen) href="{{ url('admin/'.$key) }}" @endif>
<div class="stat-top"><span class="stat-label">{{ $label }}</span>@if($canOpen) @include('shared.icon',['icon'=>'arrowUpRight']) @endif</div>
<div class="stat-value">{{ $total }}</div><div class="stat-sub"><span class="status-dot {{ intval($hint) && in_array($key,["orders","messages"])?'dot-oxblood':'dot-olive' }}"></span>{{ $hint }}</div></a>
@endforeach
</div>
<section class="panel"><div class="panel-header"><h2 class="panel-title">Quick Actions</h2></div>
<div class="panel-body inline">
@if($catalogAccess)
<a class="btn btn-primary" href="{{ url('admin/items/new') }}">@include('shared.icon',['icon'=>'plus']) Add item</a>
<a class="btn" href="{{ url('admin/categories') }}">Edit categories</a>
<a class="btn" href="{{ url('admin/settings') }}">Menu settings</a>
@endif
@if($inboxAccess)
<a class="btn" href="{{ url('admin/orders') }}">Review orders</a><a class="btn" href="{{ url('admin/messages') }}">Review messages</a>
@endif
</div></section>
<section class="panel"><div class="panel-header"><h2 class="panel-title">Operational Status</h2></div>
<div class="panel-body form-grid text-sm">
<div class="spread"><div><b>Location setup</b><div class="muted">{{ $activeBranches>1?'Branch selector enabled':($available?'Direct menu entry':'All branches disabled') }}</div></div>
<span class="badge {{ $available?'badge-active':'badge-warn' }}">{{ $available?'Menu live':'Check branches' }}</span></div>
<div class="spread"><div><b>WhatsApp ordering</b><div class="muted">{{ !$enabled?'WhatsApp ordering is turned off.':($ready?'Ordering enabled for configured locations.':'No active branch has a destination number.') }}</div></div>
<span class="badge {{ !$enabled?'badge-inactive':($ready?'badge-active':'badge-warn') }}">{{ !$enabled?'Off':($ready?'Ready':'Needs number') }}</span></div>
</div></section>
@endsection

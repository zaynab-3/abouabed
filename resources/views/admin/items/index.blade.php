@extends('layout')
@section('title','Menu Items')
@section('actions')
@if($mode==='index')
<a class="btn btn-primary btn-sm mobile-add" href="{{ url()->query('admin/items/new',$filters+['page'=>$rows->currentPage()]) }}">@include('shared.icon',['icon'=>'plus']) Add item</a>
@endif
@endsection
@section('content')
<div class="workspace-split catalog">
<div class="panel {{ $mode==='index'?'':'hide-mobile' }}">
@include('admin.items.filters')
@if($rows->count())
<div class="table-wrap"><table class="data-table responsive items-table"><thead><tr><th>Item</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@foreach($rows as $row)
<tr class="{{ $entry->is($row)?'is-selected':'' }}">
<td><div class="record"><div class="item-thumb"><img loading="lazy" alt="" src="{{ $row->image_path?asset('storage/'.$row->image_path):asset('brand/mark.webp') }}" @if(!$row->image_path) style="object-fit:contain" @endif></div><div>@php($parts=explode(' — ', $row->name['en'], 2))
<b>{{ $parts[0] }}</b>@isset($parts[1])<span class="bread-tag">{{ $parts[1] }}</span>@endisset<div class="ar muted text-xs">{{ $row->name['ar'] }}</div></div></div></td>
<td>{{ $row->category->name['en'] }}<div class="muted text-xs">Sort {{ $row->sort }}</div></td><td class="amount">${{ number_format($row->price_cents/100,2) }}</td>
<td><span class="badge {{ $row->active?'badge-active':'badge-inactive' }}">{{ $row->active?'Active':'Inactive' }}</span></td>
<td>@include('shared.actions')</td>
</tr>
@endforeach
</tbody></table></div>
@else
<p class="panel-body muted">No matching items.</p>
@endif
@include('pages')
</div>
@yield('editor')
@if($mode==='index')
<div class="panel hide-mobile">@include('admin.items.form-panel',['heading'=>'New item','action'=>'Create item'])</div>
@endif
</div>
@endsection

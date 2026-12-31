@extends('layout')
@section('title','Categories')
@section('actions')
@if($mode==='index')
<a class="btn btn-primary btn-sm mobile-add" href="{{ url()->query('admin/categories/new',$filters+['page'=>$rows->currentPage()]) }}">@include('shared.icon',['icon'=>'plus']) Add category</a>
@endif
@endsection
@section('content')
<div class="workspace-split catalog">
<div class="panel {{ $mode==='index'?'':'hide-mobile' }}">
@if($location)<div class="filter-bar"><a href="{{ url('admin/branches') }}">Branches</a> / {{ $location->name['en'] }} · Available items <a href="{{ url('admin/categories') }}">Clear</a></div>@endif
@if($rows->count())
<div class="table-wrap"><table class="data-table responsive"><thead><tr><th>Category</th><th>Details</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@foreach($rows as $row)
<tr class="{{ $entry->is($row)?'is-selected':'' }}">
<td><div class="record"><div class="cat-icon-box">@include('category-icon',['cat'=>$row])</div><div><a href="{{ url()->query('admin/items', ['category'=>$row->id,'branch'=>$location?->id]) }}"><b>{{ $row->name['en'] }}</b></a><div class="ar muted text-xs">{{ $row->name['ar'] }}</div></div></div></td>
<td><a class="catalog-link" href="{{ url()->query('admin/items', ['category'=>$row->id,'branch'=>$location?->id]) }}">{{ $row->items_count }} items →</a><div class="muted text-xs">Sort {{ $row->sort }}</div></td>
<td><span class="badge {{ $row->active?'badge-active':'badge-inactive' }}">{{ $row->active?'Active':'Inactive' }}</span></td>
<td>@include('shared.actions')</td>
</tr>
@endforeach
</tbody></table></div>
@else
<p class="panel-body muted">No records on this page.</p>
@endif
@include('pages')
</div>
@yield('editor')
@if($mode==='index')
<div class="panel hide-mobile">@include('admin.categories.form-panel',['heading'=>'New category','action'=>'Create category'])</div>
@endif
</div>
@endsection

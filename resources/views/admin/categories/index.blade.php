@extends('layout')
@section('title','Categories')
@section('actions')
<a class="btn btn-primary btn-sm" href="{{ url('admin/categories/new') }}">@include('shared.icon',['icon'=>'plus']) Add category</a>
@endsection
@section('content')
<div class="workspace-split catalog">
<div class="panel {{ $mode==='index'?'':'hide-mobile' }}">
@if($rows->count())
<div class="table-wrap"><table class="data-table responsive"><thead><tr><th>Category</th><th>Slug</th><th>Sort</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@foreach($rows as $row)
<tr class="{{ $entry->is($row)?'is-selected':'' }}">
<td><div class="record"><div class="cat-icon-box">@include('category-icon',['cat'=>$row])</div><div><b>{{ $row->name['en'] }}</b><div class="ar muted text-xs">{{ $row->name['ar'] }}</div></div></div></td>
<td>{{ $row->slug }} · {{ $row->items_count }} items</td>
<td>{{ $row->sort }}</td><td><span class="badge {{ $row->active?'badge-active':'badge-inactive' }}">{{ $row->active?'Active':'Inactive' }}</span></td>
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

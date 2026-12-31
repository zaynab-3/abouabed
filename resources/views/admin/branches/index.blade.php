@extends('layout')
@section('title','Branches')
@section('actions')
@if($mode==='index')
<a class="btn btn-primary btn-sm mobile-add" href="{{ url('admin/branches/new').'?page='.$rows->currentPage() }}">@include('shared.icon',['icon'=>'plus']) Add branch</a>
@endif
@endsection
@section('content')
<div class="workspace-split catalog">
<div class="panel {{ $mode==='index'?'':'hide-mobile' }}">
@if($rows->count())
<div class="table-wrap"><table class="data-table responsive"><thead><tr><th>Branch</th><th>Phone</th><th>WhatsApp</th><th>Sort</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@foreach($rows as $row)
<tr class="{{ $entry->is($row)?'is-selected':'' }}">
<td><div class="record"><div><b>{{ $row->name['en'] }}</b><div class="ar muted text-xs">{{ $row->name['ar'] }}</div><a class="catalog-link" href="{{ url('admin/categories').'?branch='.$row->id }}">View categories →</a></div></div></td>
<td>{{ $row->phone?:'—' }}</td><td>@if($row->whatsapp)<div class="text-xs">+{{ $row->whatsapp }}</div>@endif{{ !$row->active?'Inactive':(!$row->whatsapp?'No number':($enabled?'Ready':'Configured · off')) }}</td>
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
<div class="panel hide-mobile">@include('admin.branches.form-panel',['heading'=>'New branch','action'=>'Create branch'])</div>
@endif
</div>
@endsection

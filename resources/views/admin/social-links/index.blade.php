@extends('layout')
@section('title','Social Links')
@section('actions')
@if($mode==='index')
<a class="btn btn-primary btn-sm mobile-add" href="{{ url('admin/social-links/new').'?page='.$rows->currentPage() }}">@include('shared.icon',['icon'=>'plus']) Add link</a>
@endif
@endsection
@section('content')
<div class="workspace-split catalog">
<div class="panel {{ $mode==='index'?'':'hide-mobile' }}">
@if($rows->count())
<div class="table-wrap"><table class="data-table responsive"><thead><tr><th>Platform</th><th>Destination</th><th>Actions</th></tr></thead>
<tbody>
@foreach($rows as $row)
<tr class="{{ $entry->is($row)?'is-selected':'' }}">
<td>@include('shared.social-icon',['link'=>$row])</td><td><a href="{{ $row->url }}" rel="noopener noreferrer" target="_blank">{{ $row->url }} ↗</a></td>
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
<div class="panel hide-mobile">@include('admin.social-links.form-panel',['heading'=>'New link','action'=>'Create link'])</div>
@endif
</div>
@endsection

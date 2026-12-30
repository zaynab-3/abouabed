@extends('layout')
@section('title','Orders Inbox')
@section('content')
<div class="workspace-split" @if(!$entry) data-inbox @endif>
<div class="panel {{ $entry?'hide-mobile':'' }}">
<div class="panel-header"><span class="text-xs muted" data-refresh-state>{{ $entry?'Updates paused while viewing details':'Refreshes every 5 seconds' }}</span>
@if(!$entry)<button type="button" class="btn btn-sm" data-refresh>@include('shared.icon',['icon'=>'refresh']) Refresh</button>@endif</div>
<div data-records>
<div class="table-wrap"><table class="data-table responsive"><thead><tr><th>ID</th><th>Total</th><th>Status</th><th>Received</th></tr></thead><tbody>
@forelse($rows as $row)
<tr data-record class="{{ $entry?->is($row)?'is-selected':'' }}"><td><a href="{{ url('admin/'.$box.'/'.$row->id).'?page='.$rows->currentPage() }}">#{{ $row->id }}</a></td>
<td>${{ number_format($row->sum_cents/100,2) }}</td><td><span class="badge badge-{{ $row->status }}">{{ ucfirst($row->status) }}</span></td><td class="text-xs">{{ $row->created_at }}</td></tr>
@empty<tr><td colspan="4">No {{ $box }} yet.</td></tr>@endforelse
</tbody></table></div>
@include('pages')
</div></div>
@if($entry)
@yield('detail')
@else
<div class="panel hide-mobile"><p class="panel-body muted">Select a record to view details.</p></div>
@endif</div>
@endsection

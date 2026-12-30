@extends('admin.messages.index')
@section('detail')
<div class="panel mobile-editor-sheet">
<div class="panel-header"><h2 class="panel-title">Message #{{ $entry->id }}</h2><a class="btn btn-sm" href="{{ url('admin/'.$box).'?page='.$rows->currentPage() }}">Back</a></div>
<div class="panel-body form-grid">
<div class="sheet-feedback">@include('shared.feedback')</div>
<time class="text-xs muted">{{ $entry->created_at }}</time>
<b dir="auto">{{ $entry->name }}</b>
@if($entry->email)<span>{{ $entry->email }}</span>@endif
@if($entry->phone)<span>{{ $entry->phone }}</span>@endif
<p class="copy" dir="auto">{{ $entry->message }}</p>
<form method="post" data-editor class="form-grid">@csrf
<label class="field"><span class="field-label">Status</span>
<select name="status" class="select">@foreach($states as $state)<option value="{{ $state }}" @selected($state===$entry->status)>{{ ucfirst($state) }}</option>@endforeach</select></label>
<button class="btn btn-primary">Update status</button></form>
</div></div>
@endsection

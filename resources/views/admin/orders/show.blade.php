@extends('admin.orders.index')
@section('detail')
<div class="panel mobile-editor-sheet">
<div class="panel-header"><h2 class="panel-title">Order #{{ $entry->id }}</h2><a class="btn btn-sm" href="{{ url('admin/'.$box).'?page='.$rows->currentPage() }}">Back</a></div>
<div class="panel-body form-grid">
<div class="sheet-feedback">@include('shared.feedback')</div>
<time class="text-xs muted">{{ $entry->created_at }}</time>
<div class="alert alert-warn">WhatsApp draft. Confirm receipt manually.</div>
<b>{{ $entry->branch->name['en'] }}</b>
@foreach($entry->items as $line)
<div class="spread"><span>{{ $line->qty }} × {{ $line->name_snapshot['en'] }}</span><b>${{ number_format($line->subtotal_cents/100,2) }}</b></div>
@endforeach
<div class="spread amount"><b>Total</b><b>${{ number_format($entry->sum_cents/100,2) }}</b></div>
<form method="post" data-editor class="form-grid">@csrf
<label class="field"><span class="field-label">Status</span>
<select name="status" class="select">@foreach($states as $state)<option value="{{ $state }}" @selected($state===$entry->status)>{{ ucfirst($state) }}</option>@endforeach</select></label>
<button class="btn btn-primary">Update status</button></form>
</div></div>
@endsection

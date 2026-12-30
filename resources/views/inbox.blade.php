@extends('layout')
@section('content')
<h1>{{ ucfirst($box) }}</h1>
@if($entry)
<section>
<h2>#{{ $entry->id }} · {{ $entry->created_at }}</h2>
@if($box==='orders')
<p>{{ $entry->branch->name['en'] }} · WhatsApp draft. Confirm receipt manually.</p>
@foreach($entry->items as $item)
<p>{{ $item->qty }} × {{ $item->name_snapshot['en'] }} · ${{ number_format($item->subtotal_cents/100,2) }}</p>
@endforeach
<strong>Total ${{ number_format($entry->sum_cents/100,2) }}</strong>
@else
<p>{{ $entry->name }} · {{ $entry->phone }} · {{ $entry->email }}</p>
<p class="copy" dir="auto">{{ $entry->message }}</p>
@endif
<form method="post">@csrf<label>Status<select name="status">@foreach($states as $state)<option @selected($entry->status===$state)>{{ $state }}</option>@endforeach</select></label><button>Update</button></form>
</section>
@endif
@forelse($rows as $row)
<article><a href="{{ url('admin/'.$box.'/'.$row->id) }}">#{{ $row->id }} · {{ $row->name??'$'.number_format($row->sum_cents/100,2) }}</a>
{{ $row->status }} · {{ $row->created_at }}</article>
@empty<p>No {{ $box }} yet.</p>@endforelse
@include('pages')
@if(!$entry)
<script>
setInterval(async () => {
    if (document.hidden || document.activeElement !== document.body) return;
    try {
        const response = await fetch(location.href, {cache: "no-store"});
        if (!response.ok || response.redirected) return;
        const next = new DOMParser().parseFromString(await response.text(), "text/html").querySelector("main");
        const current = document.querySelector("main");
        if (next && next.innerHTML !== current.innerHTML) current.replaceWith(next);
    } catch {}
}, 5000);
</script>
@endif
@endsection

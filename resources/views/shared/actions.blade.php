<div class="row-actions">
<a class="btn btn-sm" href="{{ url()->query('admin/'.$section.'/'.$row->id,$filters+['page'=>$rows->currentPage()]) }}">Edit</a>
<form method="post" action="{{ url()->query('admin/'.$section.'/'.$row->id,$filters) }}" data-delete="{{ $row->platform??$row->name['en'] }}">@csrf<input type="hidden" name="return_page" value="{{ $rows->currentPage() }}"> @method('DELETE')
<button class="btn btn-sm btn-danger delete-action" aria-label="Delete {{ $row->platform??$row->name['en'] }}" title="Delete">
<svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M9 6V3h6v3M5 6l1 14q0 1 1 1h10q1 0 1-1l1-14M10 10v7m4-7v7"/></svg>
</button></form></div>

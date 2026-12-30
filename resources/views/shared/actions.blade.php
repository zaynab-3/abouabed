<div class="row-actions">
<a class="btn btn-sm" href="{{ url('admin/'.$section.'/'.$row->id).'?page='.$rows->currentPage() }}">Edit</a>
<form method="post" action="{{ url('admin/'.$section.'/'.$row->id) }}" data-delete="{{ $row->platform??$row->name['en'] }}">@csrf @method('DELETE')
<button class="btn btn-sm btn-danger">Delete</button></form></div>

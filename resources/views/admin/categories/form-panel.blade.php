<div class="panel-header"><h2 class="panel-title">{{ $heading }}</h2>
@if($mode!=='index')<a href="{{ url('admin/categories').'?page='.$rows->currentPage() }}" class="btn btn-sm">Close</a>@endif</div>
<div class="panel-body">
@if($mode!=='index')<div class="sheet-feedback">@include('shared.feedback')</div>@endif
<form data-editor class="form-grid" method="post" enctype="multipart/form-data" action="{{ url('admin/categories'.($entry->exists?'/'.$entry->id:'')) }}">
@csrf
<input type="hidden" name="return_page" value="{{ $rows->currentPage() }}">
@include('admin.categories.form')
<div class="editor-actions"><a class="btn" data-cancel href="{{ url('admin/categories').'?page='.$rows->currentPage() }}">Cancel</a>
<button class="btn btn-primary">{{ $action }}</button></div>
</form></div>

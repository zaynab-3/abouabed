<div class="panel-header"><h2 class="panel-title">{{ $heading }}</h2></div>
<form data-editor class="catalog-editor" method="post" enctype="multipart/form-data" action="{{ url('admin/branches'.($entry->exists?'/'.$entry->id:'')) }}">
@csrf
<input type="hidden" name="return_page" value="{{ $rows->currentPage() }}">
@include('shared.editor-sections',['secondary'=>'Contact & visibility','secondaryFields'=>['whatsapp','phone','map','sort','active']])
<div class="panel-body form-grid">
@if($mode!=='index')<div class="sheet-feedback">@include('shared.feedback')</div>@endif
@include('admin.branches.form')
</div>
<div class="editor-actions"><a class="btn" data-cancel href="{{ url('admin/branches').'?page='.$rows->currentPage() }}">Cancel</a>
<button class="btn btn-primary">{{ $action }}</button></div>
</form>

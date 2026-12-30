@extends('admin.social-links.index')
@section('editor')
<div class="panel mobile-editor-sheet">
@include('admin.social-links.form-panel',['heading'=>'New link','action'=>'Create link'])
</div>
@endsection

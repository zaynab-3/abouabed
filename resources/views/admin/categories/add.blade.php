@extends('admin.categories.index')
@section('editor')
<div class="panel mobile-editor-sheet">
@include('admin.categories.form-panel',['heading'=>'New category','action'=>'Create category'])
</div>
@endsection

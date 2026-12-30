@extends('admin.items.index')
@section('editor')
<div class="panel mobile-editor-sheet">
@include('admin.items.form-panel',['heading'=>'New item','action'=>'Create item'])
</div>
@endsection

@extends('admin.branches.index')
@section('editor')
<div class="panel mobile-editor-sheet">
@include('admin.branches.form-panel',['heading'=>'Edit · '.$entry->name['en'],'action'=>'Save branch'])
</div>
@endsection

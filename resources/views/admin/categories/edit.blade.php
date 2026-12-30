@extends('admin.categories.index')
@section('editor')
<div class="panel mobile-editor-sheet">
@include('admin.categories.form-panel',['heading'=>'Edit · '.$entry->name['en'],'action'=>'Save category'])
</div>
@endsection

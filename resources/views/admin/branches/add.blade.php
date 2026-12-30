@extends('admin.branches.index')
@section('editor')
<div class="panel mobile-editor-sheet">
@include('admin.branches.form-panel',['heading'=>'New branch','action'=>'Create branch'])
</div>
@endsection

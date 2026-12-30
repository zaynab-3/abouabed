@extends('admin.social-links.index')
@section('editor')
<div class="panel mobile-editor-sheet">
@include('admin.social-links.form-panel',['heading'=>'Edit · '.$entry->platform,'action'=>'Save link'])
</div>
@endsection

@extends('admin.social-links.index')
@section('editor')
<div class="panel mobile-editor-sheet">
@include('admin.social-links.form-panel',['heading'=>'Edit link','action'=>'Save link'])
</div>
@endsection

@include('shared.head')
@php
$user=auth()->user();
$catalogAccess=in_array($user->role,['owner','content_admin']);
$inboxAccess=in_array($user->role,['owner','ops_admin']);
$roleLabel=['owner'=>'Owner','content_admin'=>'Content admin','ops_admin'=>'Operations admin'][$user->role] ?? 'Staff';
@endphp
<div class="shell">
@include('shared.sidebar')
<div class="main-area">
<header class="topbar">
<div class="topbar-left"><button type="button" class="menu-toggle-btn" aria-label="Toggle navigation" aria-controls="sidebar" aria-expanded="false">@include('shared.icon',['icon'=>'menu'])</button>
<h1 class="page-title">@yield('title')</h1><span class="topbar-pill">{{ $roleLabel }}</span></div>
<div class="topbar-actions">@yield('actions')</div>
</header>
<main class="content-wrap">
@include('shared.feedback')
@yield('content')
</main>
</div></div>
<dialog id="confirm" class="modal-box">
<form method="dialog" class="form-grid"><h2 class="panel-title">Delete record?</h2>
<p></p><div class="row-actions"><button class="btn" value="cancel" autofocus>Cancel</button><button class="btn btn-danger" value="delete">Delete</button></div></form>
</dialog>
<dialog id="preview" class="modal-box"><div class="panel-header"><b>Public menu</b><form method="dialog"><button class="btn btn-sm">Close</button></form></div>
<iframe title="Public menu" data-url="{{ url('/') }}"></iframe></dialog>
</body></html>

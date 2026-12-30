<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Abou Abed · Admin</title><link rel="stylesheet" href="{{ asset('menu.css') }}"></head>
<body>
<header><nav><a href="{{ url('/') }}"><strong>Abou Abed</strong></a>
@auth
<a href="{{ url('admin') }}">Dashboard</a>
@if(in_array(auth()->user()->role,['owner','content_admin']))
@foreach(['items','categories','branches','social-links','settings'] as $tab)
<a href="{{ url('admin/'.$tab) }}">{{ Str::headline($tab) }}</a>
@endforeach
@endif
@if(in_array(auth()->user()->role,['owner','ops_admin']))
<a href="{{ url('admin/orders') }}">Orders</a><a href="{{ url('admin/messages') }}">Messages</a>
@endif
<a href="{{ url('profile') }}">Profile</a>
<form action="{{ url('logout') }}" method="post">@csrf<button>Sign out</button></form>
@endauth</nav></header>
<main>
@if(session('status'))<p role="status">{{ session('status') }}</p>@endif
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
@yield('content')</main></body></html>

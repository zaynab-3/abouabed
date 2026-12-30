@include('shared.head')
<div class="auth-screen"><div class="heritage-ribbon"></div><div class="auth-center">
<main class="auth-card form-grid">
<img width="156" style="align-self:center" src="{{ asset('brand/mark.webp') }}" alt="Abu Abed">
<h1 class="editorial-h1">@yield('title')</h1>
@include('shared.feedback')
@yield('content')
</main></div></div></body></html>

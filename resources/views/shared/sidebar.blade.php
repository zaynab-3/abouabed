<div class="sidebar-backdrop"></div>
<aside id="sidebar" class="sidebar" aria-label="Staff navigation">
<div class="heritage-ribbon"></div>
<div class="sidebar-brand"><button class="btn btn-sm drawer-close" aria-label="Close navigation">×</button><a class="brand-link" href="{{ route('admin') }}"><img width="148" src="{{ asset('brand/mark.webp') }}" alt="Abu Abed alBayrouti"></a></div>
<nav class="sidebar-nav">
@foreach([''=>['dashboard'=>'Dashboard'],'Catalog'=>$catalogAccess?['categories'=>'Categories','items'=>'Items','branches'=>'Branches','settings'=>'Menu settings','social-links'=>'Social links']:[],'Inboxes'=>$inboxAccess?['orders'=>'Orders','messages'=>'Messages']:[]] as $group=>$links)
@if($group && $links)<div class="nav-section-label">{{ $group }}</div>@endif
@foreach($links as $key=>$label)
<a class="nav-item {{ (request()->segment(2)??(request()->is('admin')?'dashboard':''))===$key?'active':'' }}" href="{{ url($key==='dashboard'?'admin':'admin/'.$key) }}">
@include('shared.icon',['icon'=>$key==='social-links'?'social':$key])<span>{{ $label }}</span>
@if($counts[$key]??0)<span class="nav-badge tabular">{{ $counts[$key] }}</span>@endif
</a>
@endforeach
@endforeach
<div class="nav-section-label">Public</div>
<a class="nav-item" data-preview href="{{ url('/') }}">@include('shared.icon',['icon'=>'external']) View public menu</a>
</nav>
<div class="sidebar-footer">
<div class="account-meta"><span class="account-name">{{ $user->name }}</span><span class="account-role">{{ $roleLabel }}</span></div>
<div class="footer-actions"><a class="btn btn-sm" href="{{ route('profile') }}">Profile</a>
<form method="post" action="{{ url('logout') }}">@csrf<button class="btn btn-sm">Sign out</button></form></div>
</div></aside>

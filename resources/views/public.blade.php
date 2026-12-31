@php
$label=fn($v)=>$v[$lang]??$v['en']??'';
$logo=$settings[$lang==='ar'?'logo_ar':'logo_en']??$settings['logo_en']??$settings['logo_ar']??null;
$brand=$lang==='ar'?'أبو عبد البيروتي':'Abu Abed alBeyruti';
@endphp
<!doctype html>
<html lang="{{ $lang }}" dir="{{ $lang==='ar'?'rtl':'ltr' }}" class="light-only">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="color-scheme" content="light only">
<meta name="supported-color-schemes" content="light">
<meta name="theme-color" content="#F5ECE1">
<title>{{ $brand }} · {{ __(ucfirst($page)) }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
  href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Cairo:wght@400;500;600;700&display=swap"
  rel="stylesheet"
/>
<link rel="stylesheet" href="{{ asset('brand/menu.css').'?v=13' }}">
</head>
<body id="top" data-version="{{ $version }}" data-version-url="{{ url('storage/menu-version.txt') }}" data-page-revision="{{ $revision }}">
<div class="app-shell">
<div class="heritage-ribbon" aria-hidden="true"></div>
<header>
<a class="home" href="#top" aria-label="{{ $brand }}">
<img src="{{ $logo ? asset('storage/'.$logo) : asset('brand/mark.webp?v=13') }}" alt="{{ $brand }}">
</a>
<nav class="languages" aria-label="{{ $lang==='ar'?'اللغة':'Language' }}">
@foreach(config('menu.languages') as $key=>$name)
@if($key!==$lang)
<a hreflang="{{ $key }}" lang="{{ $key }}" dir="auto" href="{{ request()->fullUrlWithQuery(['lang'=>$key]) }}">{{ $name }}</a>
@endif
@endforeach
</nav>
</header>
<main>

@if($errors->any())<p role="alert">{{ __('Please check your details') }} @if($errors->has('items')){{ $errors->first('items') }}@endif</p>@endif
@if($page==='menu')
<form id="selection" method="get"><input type="hidden" name="lang" value="{{ $lang }}">
@if($branches->count()>1)
<label>{{ __('Branch') }} <select name="branch" onchange="this.form.submit()">
@foreach($branches as $b)<option value="{{ $b->id }}" @selected($branch->is($b))>{{ $label($b->name) }}</option>@endforeach</select></label>
<noscript><button>{{ __('Menu') }}</button></noscript>
@endif</form>
<p id="changed" role="alert" hidden>{{ __('Review changes before ordering') }}</p>
@if($ordering)
<form action="{{ url('api/order') }}" method="post" id="cart">
@csrf
<input type="hidden" name="reference" value="{{ Str::uuid() }}">
@else
<div id="cart">
@endif
<div id="catalog" data-ordering="{{ (int)$ordering }}" data-revision="{{ $revision }}" data-branch="{{ $branch?->id }}">
@if($ordering)<input type="hidden" name="branch" value="{{ $branch->id }}">@endif
<div class="menu-banners">
@foreach(\App\Models\Setting::banners($settings) as $banner)
<img src="{{ asset('storage/'.$banner) }}" alt="{{ $brand }}" loading="lazy">
@endforeach
</div>
<nav class="chips" aria-label="{{ __('Menu') }}">
  <div class="rail">
    @foreach($categories as $cat)
      @if($cat->items->count())
        <a href="#c{{ $cat->id }}">@include('category-icon')<span class="rail-label">{{ $label($cat->name) }}</span></a>
      @endif
    @endforeach
    <span class="rail-indicator" aria-hidden="true"></span>
  </div>
</nav>
<div class="columns">
@forelse($categories->filter(fn($c)=>$c->items->count()) as $cat)
<section id="c{{ $cat->id }}">
  <h2>@include('category-icon')<span>{{ $label($cat->name) }}</span></h2>
@php
$groups=[];
foreach($cat->items as $entry){
    $pieces=explode(' — ', $label($entry->name),2);
    $last=array_key_last($groups);
    if(isset($pieces[1]) && $last!==null && $groups[$last]['variant'] && $groups[$last]['name']===$pieces[0]){
        $groups[$last]['items'][]=$entry;
    }else{
        $groups[]=['name'=>$pieces[0],'variant'=>isset($pieces[1]),'items'=>[$entry]];
    }
}
@endphp
@foreach($groups as $group)
<div class="product-group {{ $group['variant']?'has-variants':'single-product' }}">
@if($group['variant'])<h3>{{ $group['name'] }}</h3>@endif
@foreach($group['items'] as $item)
<article class="menu-row {{ $item->image_path ? 'has-photo' : '' }}" data-id="{{ $item->id }}" data-price="{{ $item->price_cents }}">
@if($item->image_path)
<button type="button" class="item-photo" aria-haspopup="dialog" aria-controls="photo-viewer"
 aria-label="{{ ['en'=>'Enlarge photo','ar'=>'تكبير الصورة','fr'=>'Agrandir la photo'][$lang] ?? 'Enlarge photo' }} · {{ $label($item->name) }}">
<img class="photo" loading="lazy" src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $label($item->name) }}">
</button>
@endif
@php($parts=explode(' — ', $label($item->name),2))
<div class="item-copy">
  <strong>@isset($parts[1])<span class="visually-hidden">{{ $parts[0] }} — </span><span class="variant">{{ $parts[1] }}</span>@else{{ $parts[0] }}@endisset</strong>
  @if($label($item->description))<small>{{ $label($item->description) }}</small>@endif
  @if($item->calories!==null)<small class="kcal">{{ $item->calories }} kcal</small>@endif
</div>
<bdi dir="ltr">${{ number_format($item->price_cents/100,2) }}</bdi>
@if($ordering)
<div class="step" dir="ltr"><button type="button" data-step="-1" aria-label="− {{ $label($item->name) }}">−</button>
<input aria-label="{{ __('Quantity') }} {{ $label($item->name) }}" type="number" value="0" min="0" max="99" inputmode="numeric">
<button type="button" data-step="1" aria-label="+ {{ $label($item->name) }}">+</button></div>
@endif
</article>
@endforeach
</div>
@endforeach
</section>
@empty<p class="empty-menu">{{ __('Menu unavailable') }}</p>@endforelse
</div>

</div>
@if($ordering)<aside id="basket" hidden><details><summary>{{ __('Your order') }} · <bdi id="total" dir="ltr"></bdi></summary><div id="lines"></div></details>
<button type="button" id="clear">{{ __('Clear') }}</button><button type="submit" data-review="{{ __('Review order') }}" data-order="{{ __('Order via WhatsApp') }}">{{ __('Order via WhatsApp') }}</button></aside>
</form>
@else</div>@endif

<dialog id="photo-viewer" aria-labelledby="photo-title">
<div class="photo-bar"><b id="photo-title"></b>
<button type="button" autofocus aria-label="{{ ['en'=>'Close','ar'=>'إغلاق','fr'=>'Fermer'][$lang] ?? 'Close' }}">×</button></div>
<img alt="">
</dialog>
@endif
</main>
<footer>
<img class="signature" src="{{ asset('brand/signature.webp') }}" loading="lazy" width="556" height="647"
 alt="{{ $lang==='ar'?'أبو عبد البيروتي · سناك بيروتي أصيل':'Abou Abed · Authentic Beiruti Snack' }}">
@if($social->isNotEmpty())
<nav class="socials" aria-label="{{ $lang==='ar'?'تابعنا':'Follow us' }}">
@foreach($social as $link)
@include('shared.social-icon')
@endforeach
</nav>
@endif
<p class="copyright">© {{ date('Y') }} {{ $lang==='ar'?'أبو عبد البيروتي':'Abu Abed alBeyruti' }}</p>
</footer>
</div>
<script defer src="{{ asset('menu.js').'?v=13' }}"></script>
</body>
</html>
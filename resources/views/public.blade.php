@php
$label=fn($v)=>$v[$lang]??$v['en']??'';
$logo=$settings[$lang==='ar'?'logo_ar':'logo_en']??$settings['logo_en']??$settings['logo_ar']??null;
$brand=$lang==='ar'?'أبو عبد البيروتي':'Abou Abed';
@endphp
<!doctype html>
<html lang="{{ $lang }}" dir="{{ $lang==='ar'?'rtl':'ltr' }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $brand }} · {{ __(ucfirst($page)) }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Readex+Pro:wght@300;400;500;600&display=swap"
    rel="stylesheet"
  />
<link rel="stylesheet" href="{{ asset('brand/menu.css').'?v=5' }}"></head>
<body id="top" data-version="{{ $version }}" data-version-url="{{ url('storage/menu-version.txt') }}" data-page-revision="{{ $revision }}">
<div class="heritage-ribbon" aria-hidden="true"></div>
<header>
@if($page==='menu')
<a class="about" href="{{ route('about') }}" aria-haspopup="dialog" aria-controls="heritage">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7v2"/></svg>
{{ __('heritage.aboutBtn') }}</a>
@else
<a class="about" href="{{ route('menu') }}">{{ __('Menu') }}</a>
@endif
<a class="home" href="{{ $page==='menu'?'#top':route('menu') }}"><img src="{{ $logo ? asset('storage/'.$logo) : asset('brand/mark.webp') }}" alt="{{ $brand }}"></a>
<nav class="lang-pill" data-lang="{{ $lang }}" aria-label="{{ $lang==='ar'?'اللغة':'Language' }}">
<span class="lang-thumb"></span>
@foreach(config('menu.languages') as $key=>$name)
<a lang="{{ $key }}" aria-label="{{ $name }}" href="{{ request()->fullUrlWithQuery(['lang'=>$key]) }}" @if($key===$lang) aria-current="true" @endif>{{ strtoupper($key) }}</a>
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
@foreach(['banner_1','banner_2','banner_3'] as $key)
@if(!empty($settings[$key]))<img src="{{ asset('storage/'.$settings[$key]) }}" alt="{{ $brand }}">@endif
@endforeach
</div>
<nav class="chips" aria-label="{{ __('Menu') }}"><div class="rail">@foreach($categories as $cat) @if($cat->items->count())<a href="#c{{ $cat->id }}">@include('category-icon'){{ $label($cat->name) }}</a>@endif @endforeach</div></nav>
<div class="columns">
@forelse($categories->filter(fn($c)=>$c->items->count()) as $cat)
<section id="c{{ $cat->id }}"><h2>@include('category-icon'){{ $label($cat->name) }}</h2>
@foreach($cat->items as $item)
<article class="menu-row" data-id="{{ $item->id }}" data-price="{{ $item->price_cents }}">
<img class="{{ $item->image_path?'photo':'placeholder' }}" loading="lazy" src="{{ $item->image_path ? asset('storage/'.$item->image_path) : ($logo ? asset('storage/'.$logo) : asset('brand/mark.webp')) }}" alt="">
@php($parts=explode(' — ', $label($item->name),2))
<div><strong>{{ $parts[0] }}@isset($parts[1])<span class="variant"> {{ $parts[1] }}</span>@endisset</strong>
@if($label($item->description))<small>{{ $label($item->description) }}</small>@endif
@if($item->calories!==null)<small>{{ $item->calories }} kcal</small>@endif
</div><bdi dir="ltr">${{ number_format($item->price_cents/100,2) }}</bdi>
@if($ordering)
<div class="step" dir="ltr"><button type="button" data-step="-1" aria-label="− {{ $label($item->name) }}">−</button>
<input aria-label="{{ __('Quantity') }} {{ $label($item->name) }}" type="number" value="0" min="0" max="99" inputmode="numeric">
<button type="button" data-step="1" aria-label="+ {{ $label($item->name) }}">+</button></div>
@endif
</article>
@endforeach
</section>
@empty<p>{{ __('Menu unavailable') }}</p>@endforelse
</div>

</div>
@if($ordering)<aside id="basket" hidden><details><summary>{{ __('Your order') }} · <bdi id="total" dir="ltr"></bdi></summary><div id="lines"></div></details>
<button type="button" id="clear">{{ __('Clear') }}</button><button type="submit" data-review="{{ __('Review order') }}" data-order="{{ __('Order via WhatsApp') }}">{{ __('Order via WhatsApp') }}</button></aside>
</form>
@else</div>@endif

<dialog id="heritage" aria-labelledby="story-heading">
<div class="grip"><b>{{ __('heritage.aboutEyebrow') }}</b>
<button type="button" aria-label="{{ $lang==='ar'?'إغلاق':'Close' }}">×</button></div>
@include('story')
</dialog>
@else
@include('story')
@endif
</main>
<footer>
<svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M13 13.5C13 9.8 18.2 7 25.2 7C31.4 7 35.8 9.2 36.2 12.1C36.6 15.2 31.6 18 24.4 18C18.5 18 14.2 16.4 13.3 14.3" stroke="#A25C3E" stroke-width="2.2" stroke-linecap="round"/>
        <path d="M10.5 39.5C10.5 34.8 16.2 33.4 24.2 33.4C31.5 33.4 36.5 31.8 38.2 26.2C38.6 30.8 38.8 34.6 35.2 36.6C31.2 38.8 18.2 36.8 10.5 39.5Z" fill="#A25C3E"/>
        <path d="M13.2 14.2V20.5" stroke="#A25C3E" stroke-width="1.5" stroke-linecap="round"/>
        <circle cx="13.2" cy="22" r="1.9" fill="#A25C3E"/>
        <path d="M11.7 24.2L10.6 32.2M13.2 24.2V32.5M14.7 24.2L15.8 32.2" stroke="#A25C3E" stroke-width="1.3" stroke-linecap="round"/>
      </svg>
      <p id="footer-signature-ar" class="font-ar-display text-xl font-bold text-oxblood leading-none mt-1">
        سناك بيروتي أصيل
      </p>
      <p id="footer-signature-en" class="text-[11px] uppercase tracking-[0.18em] text-olive font-medium">
        Authentic Beiruti Snack
      </p>
@foreach($social as $link)<a href="{{ $link->url }}">{{ $link->platform }}</a> @endforeach
</footer>
<script defer src="{{ asset('menu.js').'?v=5' }}"></script></body></html>

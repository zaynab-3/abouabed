@php
$label=fn($v)=>$v[$lang]??$v['en']??'';
$logo=$settings[$lang==='ar'?'logo_ar':'logo_en']??$settings['logo_en']??$settings['logo_ar']??null;
$brand=$lang==='ar'?'أبو عبد البيروتي':'Abou Abed';
@endphp
<!doctype html>
<html lang="{{ $lang }}" dir="{{ $lang==='ar'?'rtl':'ltr' }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $brand }} · {{ __(ucfirst($page)) }}</title>
<link rel="stylesheet" href="{{ asset('menu.css') }}">
<link rel="stylesheet" href="{{ asset('brand/menu.css') }}"></head>
<body>
<header>
<a class="home" href="{{ route('menu') }}"><img src="{{ $logo ? asset('storage/'.$logo) : asset('brand/mark.webp') }}" alt="{{ $brand }}"></a>
<nav class="languages">
@foreach(config('menu.languages') as $key=>$name)
@if($key!==$lang)<a lang="{{ $key }}" href="{{ request()->fullUrlWithQuery(['lang'=>$key]) }}">{{ $name }}</a>@endif
@endforeach
</nav>
@if($page==='about' || $label($settings['about']??[]))
<a class="about" href="{{ $page==='about'?route('menu'):route('about') }}">{{ $page==='about'?__('Menu'):__('About') }}</a>
@endif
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
<nav class="chips">@foreach($categories as $cat) @if($cat->items->count())<a href="#c{{ $cat->id }}">@if($cat->image_path)<img class="icon" src="{{ asset('storage/'.$cat->image_path) }}" alt="">@elseif($cat->emoji)<span aria-hidden="true">{{ $cat->emoji }}</span> @endif{{ $label($cat->name) }}</a>@endif @endforeach</nav>
<div class="columns">
@forelse($categories->filter(fn($c)=>$c->items->count()) as $cat)
<section id="c{{ $cat->id }}"><h2>@if($cat->image_path)<img class="icon" src="{{ asset('storage/'.$cat->image_path) }}" alt="">@elseif($cat->emoji)<span aria-hidden="true">{{ $cat->emoji }}</span> @endif{{ $label($cat->name) }}</h2>
@foreach($cat->items as $item)
<article data-id="{{ $item->id }}" data-price="{{ $item->price_cents }}">
<img class="{{ $item->image_path?'photo':'placeholder' }}" loading="lazy" src="{{ $item->image_path ? asset('storage/'.$item->image_path) : ($logo ? asset('storage/'.$logo) : asset('brand/mark.webp')) }}" alt="">
@php($parts=explode(' — ', $label($item->name),2))
<div><strong>{{ $parts[0] }}@isset($parts[1])<span class="variant"> {{ $parts[1] }}</span>@endisset</strong>
@if($label($item->description))<small>{{ $label($item->description) }}</small>@endif
@if($item->calories!==null)<small>{{ $item->calories }} kcal</small>@endif
</div><i aria-hidden="true"></i><bdi dir="ltr">${{ number_format($item->price_cents/100,2) }}</bdi>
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
<script defer src="{{ asset('menu.js').'?v=3' }}"></script>
@elseif($page==='about')
<h1>{{ __('About') }}</h1><p class="copy">{{ $label($settings['about']??[]) ?: $brand }}</p>
@endif
</main>
<footer><img src="{{ asset('brand/person.webp') }}" loading="lazy" alt="">
@foreach($social as $link)<a href="{{ $link->url }}">{{ $link->platform }}</a> @endforeach</footer>
</body></html>

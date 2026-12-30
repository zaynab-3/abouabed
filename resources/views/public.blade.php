@php
$label=fn($v)=>$v[$lang]??$v['en']??'';
$logo=$settings[$lang==='ar'?'logo_ar':'logo_en']??$settings['logo_en']??$settings['logo_ar']??null;
$brand=$lang==='ar'?'أبو عبد البيروتي':'Abou Abed';
@endphp
<!doctype html>
<html lang="{{ $lang }}" dir="{{ $lang==='ar'?'rtl':'ltr' }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $brand }} · {{ __(ucfirst($page)) }}</title>
<link rel="stylesheet" href="{{ asset('menu.css') }}"></head>
<body>
<header>
<nav><a href="{{ route('menu') }}">@if($logo)<img src="{{ asset('storage/'.$logo) }}" alt="{{ $brand }}">@else<strong>{{ $brand }}</strong>@endif</a>
@foreach(config('menu.languages') as $key=>$name)
<a lang="{{ $key }}" href="{{ request()->fullUrlWithQuery(['lang'=>$key]) }}" @if($lang===$key) aria-current="true" @endif>{{ $name }}</a>
@endforeach</nav>
<nav>@foreach(['menu','about','contact'] as $link)<a href="{{ route($link,['lang'=>$lang,'branch'=>$branch?->id]) }}" @if($page===$link) aria-current="page" @endif>{{ __(ucfirst($link)) }}</a>@endforeach</nav>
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
<input type="search" id="search" aria-label="{{ __('Search') }}" placeholder="{{ __('Search') }}">
<p id="changed" role="alert" hidden>{{ __('Review changes before ordering') }}</p>
<form action="{{ url('api/order') }}" method="post" id="cart">
@csrf
<input type="hidden" name="reference" value="{{ Str::uuid() }}">
<div id="catalog" data-revision="{{ $revision }}" data-branch="{{ $branch?->id }}">
<input type="hidden" name="branch" value="{{ $branch?->id }}">
<nav class="chips">@foreach($categories as $cat) @if($cat->items->count())<a href="#c{{ $cat->id }}">{{ $cat->emoji }} {{ $label($cat->name) }}</a>@endif @endforeach</nav>
@forelse($categories->filter(fn($c)=>$c->items->count()) as $cat)
<section id="c{{ $cat->id }}"><h2>{{ $cat->emoji }} {{ $label($cat->name) }}</h2>
@foreach($cat->items as $item)
<article data-id="{{ $item->id }}" data-price="{{ $item->price_cents }}">
@if($item->image_path)<img loading="lazy" src="{{ asset('storage/'.$item->image_path) }}" alt="">@endif
<div><strong>{{ $label($item->name) }}</strong>
@if($label($item->description))<small>{{ $label($item->description) }}</small>@endif
@if($item->calories!==null)<small>{{ $item->calories }} kcal</small>@endif
</div><bdi dir="ltr">${{ number_format($item->price_cents/100,2) }}</bdi>
@if($branch->whatsapp)
<div class="step" dir="ltr"><button type="button" data-step="-1" aria-label="− {{ $label($item->name) }}">−</button>
<input aria-label="{{ __('Quantity') }} {{ $label($item->name) }}" type="number" value="0" min="0" max="99" inputmode="numeric">
<button type="button" data-step="1" aria-label="+ {{ $label($item->name) }}">+</button></div>
@endif
</article>
@endforeach
</section>
@empty<p>{{ __('Menu unavailable') }}</p>@endforelse
@if(!$branch?->whatsapp)<p>{{ __('Ordering unavailable') }}</p>@endif
</div>
<p id="empty" hidden>{{ __('No matches') }}</p>
<aside id="basket" hidden><details><summary>{{ __('Your order') }} · <bdi id="total" dir="ltr"></bdi></summary><div id="lines"></div></details>
<button type="button" id="clear">{{ __('Clear') }}</button><button type="submit" data-review="{{ __('Review order') }}" data-order="{{ __('Order via WhatsApp') }}">{{ __('Order via WhatsApp') }}</button></aside>
</form>
<script defer src="{{ asset('menu.js') }}"></script>
@elseif($page==='about')
<h1>{{ __('About') }}</h1><p class="copy">{{ $label($settings['about']??[]) ?: $brand }}</p>
@else
<h1>{{ __('Contact') }}</h1>
<p>{{ $label($settings['address']??[]) }} <bdi>{{ $settings['phone']??'' }} {{ $settings['email']??'' }}</bdi></p>
@foreach($branches as $b)
<section><h2>{{ $label($b->name) }}</h2>{{ $label($b->address) }}
@if($b->phone)<a dir="ltr" href="tel:{{ $b->phone }}">{{ $b->phone }}</a>@endif
@if($b->map)<a href="{{ $b->map }}">{{ __('Directions') }}</a>@endif
@if($b->whatsapp)<a href="https://wa.me/{{ $b->whatsapp }}">WhatsApp</a>@endif</section>
@endforeach
@if(session('sent'))<p role="status">{{ __('Message sent') }}</p>@endif
<form method="post" action="{{ url('api/contact') }}" class="panel">@csrf
@foreach(['name','email','phone'] as $field)
<label>{{ __(ucfirst($field)) }}<input name="{{ $field }}" type="{{ $field==='email'?'email':'text' }}" value="{{ old($field) }}" @required($field==='name')></label>
@endforeach
<label>{{ __('Message') }}<textarea name="message" required maxlength="3000">{{ old('message') }}</textarea></label>
<button>{{ __('Send') }}</button></form>
@endif
</main>
<footer>@foreach($social as $link)<a href="{{ $link->url }}">{{ $link->platform }}</a> @endforeach</footer>
</body></html>

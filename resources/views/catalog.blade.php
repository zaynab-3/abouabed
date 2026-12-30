@extends('layout')
@section('content')
@php($base=url('admin/'.$section))
<h1>{{ Str::headline($section) }}</h1>
<details class="panel" @if($entry->exists||$errors->any()) open @endif>
<summary>{{ $entry->exists?'Edit #'.$entry->id:'Add '.Str::singular($section) }}</summary>
<form method="post" class="fields" enctype="multipart/form-data" action="{{ url()->current() }}">@csrf
@if($section==='social-links')
<label>Platform<input name="platform" value="{{ old('platform',$entry->platform) }}" required></label>
<label>URL<input type="url" name="url" value="{{ old('url',$entry->url) }}" required></label>
@else
@include('translations',['fields'=>match($section){'items'=>['name','description'],'branches'=>['name','address'],default=>['name']}])
<label>Sort order<input name="sort" type="number" min="0" value="{{ old('sort',$entry->sort??0) }}" required></label>
<label><input type="hidden" name="active" value="0"><input name="active" type="checkbox" value="1" @checked(old('active',$entry->active??true))> Active</label>
@if($section==='items')
<label>Category<select name="category_id" required>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$entry->category_id)==$c->id)>{{ $c->name['en'] }}</option>@endforeach</select></label>
<label>Price (USD)<input type="number" min="0" step=".01" name="price" value="{{ old('price',$entry->exists?$entry->price_cents/100:'') }}" required></label>
<label>Calories<input type="number" name="calories" value="{{ old('calories',$entry->calories) }}"></label>
<label>Image<input type="file" accept=".jpg,.jpeg,.png,.webp" name="image"></label>
@if($entry->image_path)<label><img src="{{ asset('storage/'.$entry->image_path) }}" alt=""><input type="checkbox" name="remove_image" value="1"> Remove</label>@endif
<fieldset><legend>Hide at these branches</legend>
@php($excluded=old('hidden',$entry->hiddenAt->modelKeys()))
@foreach($branches as $b)<label><input type="checkbox" name="hidden[]" value="{{ $b->id }}" @checked(in_array($b->id,$excluded))> {{ $b->name['en'] }}</label>@endforeach</fieldset>
@elseif($section==='branches')
<label>WhatsApp number
<span dir="ltr" style="display:flex;align-items:center;gap:10px"><b>+961</b>
<input type="tel" inputmode="tel" name="whatsapp" placeholder="XX XXX XXX" value="{{ old('whatsapp',preg_replace('/^961/', '', $entry->whatsapp ?? '')) }}"></span>
<small>Leave blank to disable checkout here. Turn on ordering separately in Settings.</small></label>
<label>Phone<input name="phone" value="{{ old('phone',$entry->phone) }}"></label>
<label>Map URL<input type="url" name="map" value="{{ old('map',$entry->map) }}"></label>
@else
<label>Slug<input name="slug" required value="{{ old('slug',$entry->slug) }}"></label>
<label>Category icon<input type="file" accept=".jpg,.jpeg,.png,.webp" name="image">
<small>Transparent square PNG or WebP recommended. Up to 1024 × 1024 and 512 KB. JPG is also supported.</small></label>
@if($entry->image_path)<label><img src="{{ asset('storage/'.$entry->image_path) }}" alt=""><input type="checkbox" name="remove_image" value="1"> Remove icon</label>@endif
<label>Fallback emoji (optional)<input name="emoji" value="{{ old('emoji',$entry->emoji) }}"></label>
@endif
@endif
<button>Save</button> <a href="{{ $base }}">Cancel</a>
</form></details>
@foreach($rows as $row)
<article>
<div><strong>{{ $row->platform??$row->name['en'] }}</strong> <small dir="auto">{{ $row->url??$row->name['ar'] }}</small>
@if($section==='items')<small>{{ $row->category->name['en'] }} · ${{ number_format($row->price_cents/100,2) }}</small>@endif
@if($section!=='social-links'&&!$row->active) <em>Inactive</em>@endif</div>
<a href="{{ $base.'/'.$row->id }}">Edit</a>
<form method="post" action="{{ $base.'/'.$row->id }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="danger">Delete</button></form>
</article>
@endforeach
@include('pages')
@endsection

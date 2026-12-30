@foreach($fields as $field)
<div class="form-row-2 translations">
@foreach(config('menu.languages') as $lang=>$text)
@php($value=old("$field.$lang",isset($entry)?($entry->$field[$lang]??''):($settings[$field][$lang]??'')))
<label class="field"><span class="field-label">{{ ucfirst($field) }} · {{ $text }} {{ $field==='name' && $lang!=='fr'?'*':'' }}</span>
@if($field==='name')
<input class="input" name="name[{{ $lang }}]" value="{{ $value }}" lang="{{ $lang }}" dir="{{ $lang==='ar'?'rtl':'ltr' }}" maxlength="140" @required($lang!=='fr')>
@else
<textarea class="textarea" name="{{ $field }}[{{ $lang }}]" lang="{{ $lang }}" dir="{{ $lang==='ar'?'rtl':'ltr' }}" maxlength="4000">{{ $value }}</textarea>
<small class="field-help" data-length></small>
@endif
@error("$field.$lang")<span class="field-error">{{ $message }}</span>@enderror
</label>
@endforeach
</div>
@endforeach

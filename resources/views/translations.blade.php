@foreach($fields as $field)
@foreach(config('menu.languages') as $lang=>$text)
@php($value=old("$field.$lang",isset($entry)?($entry->$field[$lang]??''):($settings[$field][$lang]??'')))
<label>{{ ucfirst($field) }} · {{ $text }}
@if($field==='name')
<input name="name[{{ $lang }}]" value="{{ $value }}" lang="{{ $lang }}" dir="auto" @required($lang!=='fr')>
@else
<textarea lang="{{ $lang }}" dir="auto" name="{{ $field }}[{{ $lang }}]">{{ $value }}</textarea>
@endif
</label>
@endforeach
@endforeach

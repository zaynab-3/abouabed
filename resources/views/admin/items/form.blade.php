<div class="form-grid" id="editor-details">
<label class="field"><span class="field-label">Category *</span><select class="select" required name="category_id"><option value="">Select category</option>
@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id',$entry->category_id??($filters['category']??null))==$cat->id)>{{ $cat->name['en'] }}{{ $cat->active?'':' (inactive)' }}</option>@endforeach
</select></label>
@include('translations',['fields'=>['name','description']])
<div class="form-row-2">
<label class="field"><span class="field-label">Price (USD) *</span><span class="prefix-group"><span class="prefix-addon">$</span><input class="input" required name="price" type="number" step=".01" min="0" max="99999" value="{{ old('price',$entry->exists?number_format($entry->price_cents/100,2,'.',''):'') }}"></span></label>
<label class="field"><span class="field-label">Calories</span><input class="input" name="calories" type="number" min="0" max="99999" value="{{ old('calories',$entry->calories) }}"></label>
</div>
</div>
<div class="form-grid" id="editor-display">
@include('shared.upload',['caption'=>'Item photo','key'=>'image','path'=>$entry->image_path,'limit'=>3072,'pixels'=>5000])
@include('shared.visibility')
@php($excluded=session()->hasOldInput()?old('hidden',[]):$entry->hiddenAt->modelKeys())
@if($branches->count())
<details class="disclosure" @if($excluded || $branches->count()>1) open @endif><summary>Location exclusions</summary>
<p class="field-help">Checked locations will hide this item.</p>
@foreach($branches as $b)<label class="checkbox-row"><input type="checkbox" name="hidden[]" value="{{ $b->id }}" @checked(in_array($b->id,(array)$excluded))> {{ $b->name['en'] }}</label>@endforeach
</details>
@endif

</div>

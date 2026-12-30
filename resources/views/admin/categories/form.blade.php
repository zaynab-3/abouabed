<div class="form-grid" id="editor-details">
<div class="alert alert-info"><div><div class="field-help">Public pill &amp; heading preview</div>
<div class="inline"><span class="pill" data-pill></span><b data-pill></b></div></div></div>
@include('translations',['fields'=>['name']])
<label class="field"><span class="field-label">Slug *</span><input class="input" name="slug" maxlength="60" required pattern="[a-zA-Z0-9_\-]+" value="{{ old('slug',$entry->slug) }}" placeholder="sandwiches"><small class="field-help">Letters, numbers, underscores and hyphens. Must be unique.</small></label>
</div>
<div class="form-grid" id="editor-display">
<label class="field"><span class="field-label">Emoji fallback</span><input class="input" name="emoji" maxlength="8" value="{{ old('emoji',$entry->emoji) }}"><small class="field-help">Uploaded icons take priority over emoji and built-in symbols.</small></label>
@include('shared.upload',['caption'=>'Category icon','allowSvg'=>true,'key'=>'image','path'=>$entry->image_path,'limit'=>512,'pixels'=>1024])
@include('shared.visibility')

</div>

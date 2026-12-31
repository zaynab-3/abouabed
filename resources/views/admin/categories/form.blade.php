<div class="form-grid" id="editor-details">
@include('translations',['fields'=>['name']])
</div>
<div class="form-grid" id="editor-display">
<label class="field"><span class="field-label">Emoji fallback</span><input class="input" name="emoji" maxlength="8" value="{{ old('emoji',$entry->emoji) }}"><small class="field-help">Uploaded icons take priority over emoji and built-in symbols.</small></label>
@include('shared.upload',['caption'=>'Category icon','allowSvg'=>true,'key'=>'image','path'=>$entry->image_path,'limit'=>512,'pixels'=>1024])
@include('shared.visibility')

</div>

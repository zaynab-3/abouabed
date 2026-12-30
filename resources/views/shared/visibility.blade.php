<div class="form-row-2">
<label class="field"><span class="field-label">Sort order *</span><input class="input" type="number" name="sort" min="0" max="999999" value="{{ old('sort',$entry->sort??($rows->total()+1)*10) }}" required></label>
<label class="checkbox-row"><input type="hidden" name="active" value="0"><input type="checkbox" name="active" value="1" @checked(old('active',$entry->active??true))> Active</label></div>

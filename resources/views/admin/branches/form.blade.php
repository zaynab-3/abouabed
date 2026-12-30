<div class="form-grid" id="editor-details">
@include('translations',['fields'=>['name','address']])
</div>
<div class="form-grid" id="editor-display">
<div class="form-row-2"><label class="field"><span class="field-label">Phone</span><input class="input" maxlength="40" type="tel" name="phone" value="{{ old('phone',$entry->phone) }}"></label>
<label class="field"><span class="field-label">WhatsApp destination</span>
<span class="prefix-group"><span class="prefix-addon">+961</span><input class="input" type="tel" name="whatsapp" placeholder="XX XXX XXX" value="{{ preg_replace('/^961(?=\d{7,8}$)/','',old('whatsapp',$entry->whatsapp)??'') }}"></span></label></div>
<div class="field-help">Leave blank to disable orders here. Global ordering is {{ $enabled?'on':'off' }} in <a href="{{ url('admin/settings') }}">Menu settings</a>.</div>
<label class="field"><span class="field-label">Map URL</span><input class="input" name="map" type="url" maxlength="255" value="{{ old('map',$entry->map) }}"></label>
@include('shared.visibility')

</div>

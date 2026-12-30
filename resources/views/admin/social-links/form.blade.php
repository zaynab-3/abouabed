<label class="field"><span class="field-label">Platform *</span><input class="input" required name="platform" maxlength="30" value="{{ old('platform',$entry->platform) }}"></label>
<label class="field"><span class="field-label">Destination URL *</span><input class="input" name="url" required type="url" maxlength="255" placeholder="https://" value="{{ old('url',$entry->url) }}"></label>
@if($entry->exists)<a target="_blank" rel="noopener noreferrer" href="{{ $entry->url }}">Preview saved link ↗</a>@endif

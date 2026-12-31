<label class="field"><span class="field-label">Destination URL *</span><input class="input" name="url" required type="url" maxlength="255" placeholder="https://" value="{{ old('url',$entry->url) }}"></label>
<p class="field-help">The icon is selected automatically from the URL.</p>
@if($entry->exists)<a target="_blank" rel="noopener noreferrer" href="{{ $entry->url }}">Preview saved link ↗</a>@endif

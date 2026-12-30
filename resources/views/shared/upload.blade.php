<div class="field"><span class="field-label">{{ $caption }}</span>
<div class="upload-box" data-max="{{ $limit }}" data-size="{{ $pixels }}">
<img class="upload-thumb" src="{{ $path?asset('storage/'.$path):asset('brand/mark.webp') }}" data-default="{{ asset('brand/mark.webp') }}" alt="">
<div class="upload-meta"><div class="text-xs" data-meta>{{ $path?'Saved image':'No image uploaded' }}</div>
<div class="field-help">@if($allowSvg??false)SVG, @endif PNG, JPEG, WebP · {{ $limit }} KB · {{ $pixels }} × {{ $pixels }} max{{ ($allowSvg??false)?' for raster images':'' }}</div></div>
<label class="btn btn-sm"><span>{{ $path?'Replace':'Upload' }}</span><input aria-label="{{ $caption }}" class="sr-only" name="{{ $key }}" type="file" accept="image/png,image/jpeg,image/webp{{ ($allowSvg??false)?',image/svg+xml,.svg':'' }}"></label>
<input type="hidden" name="remove_{{ $key }}" value="0">
<button type="button" class="btn btn-danger btn-sm" @if(!$path) hidden @endif>Remove</button>
<span class="field-error" role="alert">@error($key){{ $message }}@enderror</span>
</div></div>

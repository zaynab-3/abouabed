<div class="editor-sections" hidden role="group" aria-label="Editor sections"
     data-initial="{{ $errors->hasAny($secondaryFields) ? 'editor-display' : 'editor-details' }}">
<button type="button" aria-controls="editor-details">Details</button>
<button type="button" aria-controls="editor-display">{{ $secondary }}</button>
</div>

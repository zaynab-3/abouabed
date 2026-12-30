@if($cat->image_path)<img class="icon" src="{{ asset('storage/'.$cat->image_path) }}" alt="">
@elseif($cat->emoji)<span aria-hidden="true">{{ $cat->emoji }}</span>
@elseif($cat->slug==='sandwiches')
<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 14.5L14.5 5a3.5 3.5 0 0 1 5 5L10 19.5a3.5 3.5 0 0 1-5-5Z"/><path d="M8.5 11L13 15.5"/><path d="M12 7.5L16.5 12"/></svg>
@elseif($cat->slug==='drinks')
<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10l-1.2 12a2 2 0 0 1-2 1.8h-3.6a2 2 0 0 1-2-1.8L7 7Z"/><path d="M6 7h12"/><path d="M14 7l1.5-4h2.5"/></svg>
@endif

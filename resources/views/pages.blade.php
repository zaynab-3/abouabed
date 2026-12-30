@if($rows->total())
<nav class="pager" aria-label="Pagination">
<span class="muted tabular">{{ $rows->firstItem()??0 }}–{{ $rows->lastItem()??0 }} of {{ $rows->total() }}</span>
@if($rows->hasPages())
<div>
@if($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}" rel="prev" aria-label="Previous page">‹</a>@endif
@for($number=max(1,min($rows->currentPage()-2,$rows->lastPage()-4));$number<=min($rows->lastPage(),max(5,$rows->currentPage()+2));$number++)
<a href="{{ $rows->url($number) }}" @if($number===$rows->currentPage()) aria-current="page" @endif>{{ $number }}</a>
@endfor
@if($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}" rel="next" aria-label="Next page">›</a>@endif
</div>
@endif
</nav>
@endif

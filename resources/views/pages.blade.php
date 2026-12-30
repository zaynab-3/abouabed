@if($rows->hasPages())
<nav class="pagination spread">
@if($rows->previousPageUrl())<a class="btn btn-sm" href="{{ $rows->previousPageUrl() }}">Previous</a>@endif
<span>{{ $rows->currentPage() }} / {{ $rows->lastPage() }}</span>
@if($rows->nextPageUrl())<a class="btn btn-sm" href="{{ $rows->nextPageUrl() }}">Next</a>@endif
</nav>
@endif

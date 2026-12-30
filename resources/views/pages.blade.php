<nav>@if($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}">Previous</a>@endif
{{ $rows->currentPage() }} / {{ $rows->lastPage() }}
@if($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}">Next</a>@endif</nav>

<form class="filter-bar" action="{{ url('admin/items') }}" id="filters">
<input class="input" name="q" type="search" dir="auto" aria-label="Search items" placeholder="Search items…" maxlength="140" value="{{ $filters['q']??'' }}">
<button type="button" id="toggle-filters" class="btn btn-sm" hidden aria-expanded="false" aria-controls="filter-options">
<svg viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2 6h4m4 0h8M2 14h8m4 0h4"/><circle cx="8" cy="6" r="2"/><circle cx="12" cy="14" r="2"/></svg>
Filters <span id="filter-count" hidden></span></button>
<button type="reset" class="btn btn-sm">Clear</button>
<div id="filter-options">
<select class="select" aria-label="Category" name="category"><option value="">All categories</option>
@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(($filters['category']??null)==$cat->id)>{{ $cat->name['en'] }}</option>@endforeach
</select>
@if($branches->count())
<select class="select" aria-label="Branch availability" name="branch"><option value="">All branches</option>
@foreach($branches as $b)<option value="{{ $b->id }}" @selected($location?->is($b))>{{ $b->name['en'] }}</option>@endforeach
</select>
@endif
<select class="select" name="state" aria-label="Status">
<option value="">All statuses</option>
@foreach(['active','inactive'] as $state)<option value="{{ $state }}" @selected(($filters['state']??'')===$state)>{{ ucfirst($state) }}</option>@endforeach
</select>
</div>
<div id="branch-link">@if($location)
<a href="{{ url()->query('admin/categories',['branch'=>$location->id]) }}">{{ $location->name['en'] }} › Categories</a>
@endif</div>
<noscript><button>Apply</button></noscript>
<span role="status"></span>
</form>

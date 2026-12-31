<form class="filter-bar" action="{{ url('admin/items') }}" id="filters">
@if($location)
<a href="{{ url()->query('admin/categories',['branch'=>$location->id]) }}">{{ $location->name['en'] }} › Categories</a>
@endif
<input class="input" name="q" type="search" dir="auto" aria-label="Search items" placeholder="Search items…" maxlength="140" value="{{ $filters['q']??'' }}">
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
<button type="reset" class="btn btn-sm">Clear</button>
<noscript><button>Apply</button></noscript>
<span role="status"></span>
</form>

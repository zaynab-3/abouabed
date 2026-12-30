<div class="story">
<h2 id="story-heading">{{ __('heritage.aboutTitle') }}</h2>
<p>{{ $label($settings['about']??[]) ?: __('heritage.aboutStory') }}</p>
<div class="values">
@foreach(['vision','mission'] as $key)
<div><h3>{{ __('heritage.'.$key.'Label') }}</h3><p>{{ __('heritage.'.$key.'Text') }}</p></div>
@endforeach
</div>
<h3>{{ __('heritage.pillarsHeading') }}</h3>
<div class="pillars">
@foreach(__('heritage.pillars') as [$title,$text])
<div><h4>{{ $title }}</h4><p>{{ $text }}</p></div>
@endforeach
</div>
</div>

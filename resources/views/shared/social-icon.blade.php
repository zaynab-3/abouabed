@php
$network = Str::slug(\App\Models\SocialLink::network($link->url) ?? $link->platform, '');
$iconId = match($network) {
    'instagram','ig'=>'instagram','facebook','fb'=>'facebook','twitter','x'=>'x-twitter',
    'whatsapp','wa'=>'whatsapp','youtube','yt'=>'youtube','tiktok'=>'tiktok',
    'snapchat'=>'snapchat','linkedin'=>'linkedin','telegram'=>'telegram','threads'=>'threads',
    'pinterest'=>'pinterest','googlemaps','maps'=>'map-location-dot','website','web'=>'globe',
    default=>'link',
};
$set = in_array($iconId,['map-location-dot','globe','link'])?'fa6-solid':'fa6-brands';
@endphp
<a class="social-icon" href="{{ $link->url }}" aria-label="{{ $link->platform }}" title="{{ $link->platform }}" target="_blank" rel="noopener noreferrer">
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7 0l4-4a5 5 0 0 0-7-7l-2 2M14 11a5 5 0 0 0-7 0l-4 4a5 5 0 0 0 7 7l2-2"/></svg>
<img loading="lazy" referrerpolicy="no-referrer" width="22" height="22" src="https://api.iconify.design/{{ $set }}/{{ $iconId }}.svg?color=%2382462e" alt="">
</a>

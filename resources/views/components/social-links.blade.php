@props(['iconsOnly' => false])

<ul {{ $attributes }}>
    @foreach (config('fipme.site.social') as $network)
        <li>
            <a href="{{ $network['url'] }}" target="_blank" rel="noopener" @if ($iconsOnly) aria-label="{{ $network['label'] }}" @endif>
                <i class="fa-brands {{ $network['icon'] }}" aria-hidden="true"></i>
                @unless ($iconsOnly) <span>{{ $network['label'] }}</span> @endunless
            </a>
        </li>
    @endforeach
</ul>

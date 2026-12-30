@props(['links', 'iconsOnly' => false])

@if ($links)
    <ul {{ $attributes }}>
        @foreach (App\Enums\SocialNetwork::cases() as $network)
            @continue(empty($links[$network->value]))
            <li>
                <a href="{{ $links[$network->value] }}" target="_blank" rel="noopener" @if ($iconsOnly) aria-label="{{ $network->label() }}" @endif>
                    <i class="fa-brands {{ $network->icon() }}" aria-hidden="true"></i>
                    @unless ($iconsOnly) <span>{{ $network->label() }}</span> @endunless
                </a>
            </li>
        @endforeach
    </ul>
@endif

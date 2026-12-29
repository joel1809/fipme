{{-- Bandeau « Infos flash » : fipme.js le fait défiler. Sans JavaScript, les messages restent lisibles, sans mouvement. --}}
@props(['flashes'])

<section class="flash-news" aria-label="Infos flash" data-flash-news>
    <span class="flash-label">Infos flash</span>
    <div class="flash-news__window">
        <div class="flash-news__track">
            <ul>
                @foreach ($flashes as $flash)
                    <li>
                        @if ($flash->url)
                            <a href="{{ $flash->url }}" @if ($flash->leadsToAnotherSite()) target="_blank" rel="noopener" @endif>{{ $flash->text }}</a>
                        @else
                            {{ $flash->text }}
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <button type="button" class="flash-news__toggle" hidden><i class="fa-solid fa-pause" aria-hidden="true"></i></button>
</section>

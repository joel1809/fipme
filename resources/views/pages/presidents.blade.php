<x-layout title="Historique des présidents" description="Les présidents de la FIPME depuis sa création en 1995.">
    <x-page-header title="Historique des présidents" intro="Ceux qui ont conduit la fédération depuis 1995." parent="La FIPME" image="5" />

    <section class="rts-why-choose-area rts-section-gapTop fipme-bg fipme-bg--light" style="--bg: url('{{ asset('theme/assets/images/why/bg-1.webp') }}')">
        <div class="container">
            <div class="rts-why-choose-wrapper">
                <div class="row justify-content-between gy-5">
                    <div class="col-lg-5">
                        <div class="why-choose-content-area rts-sticky-top">
                            <x-section-title eyebrow="Chronologie" title="Une fédération portée par ses dirigeants">
                                <p class="desc">La fédération est née en 1995 autour de Jean-Baptiste Amethier, son premier président. Cinq dirigeants s’y sont succédé.</p>
                            </x-section-title>
                            <div class="fipme-actions">
                                <a href="{{ route('governance') }}" class="rts-btn btn-primary">Le conseil actuel <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                                <a href="{{ route('president.message') }}" class="rts-btn btn-primary-2">Mot du président</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <ol class="why-choose-item-wrapper">
                            @foreach (config('fipme.governance.presidents') as $president)
                                <li class="why-choose-item">
                                    <div class="icon"><x-avatar :name="$president['name']" /></div>
                                    <div class="content">
                                        <p class="fipme-period">{{ $president['period'] }}</p>
                                        <h3 class="title">{{ $president['name'] }}</h3>
                                        @if ($president['text'])
                                            <p class="desc">{{ $president['text'] }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="horizontal-wrapper" aria-hidden="true">
            <p class="why-title rts-horizontal-anim" dir="ltr">Depuis 1995, au service des PME</p>
        </div>
    </section>
</x-layout>

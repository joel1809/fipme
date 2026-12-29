<x-layout title="Nos commissions" description="Les huit commissions techniques de la FIPME et leurs responsables.">
    <x-page-header title="Nos commissions" intro="Huit commissions techniques préparent les positions et les actions de la fédération." parent="Réseau" image="6" />

    <section class="rts-service-area rts-section-gap fipme-bg fipme-bg--light" style="--bg: url('{{ asset('theme/assets/images/services/05.webp') }}')">
        <div class="container">
            <x-section-title eyebrow="Travail technique" title="Huit domaines, une même exigence" variant="two" watermark="Réseau" center />
            <div class="rts-service-wrapper-two">
                <div class="row g-4 justify-content-center">
                    @foreach (config('fipme.governance.commissions') as $commission)
                        <div class="col-xl-4 col-md-6">
                            <x-icon-card :icon="$commission['icon']" :title="$commission['title']" :text="$commission['text']">
                                <x-slot:footer>
                                    <dl class="fipme-roles">
                                        <div><dt>Présidence</dt><dd>{{ $commission['president'] }}</dd></div>
                                        @if ($commission['vice_president'])
                                            <div><dt>Vice-présidence</dt><dd>{{ $commission['vice_president'] }}</dd></div>
                                        @endif
                                    </dl>
                                </x-slot:footer>
                            </x-icon-card>
                        </div>
                    @endforeach
                </div>
                <div class="bottom-desc">
                    <p>Une question sur nos travaux ? <a href="{{ route('contact.create') }}">Écrivez au secrétariat</a>.</p>
                </div>
            </div>
        </div>
    </section>
</x-layout>

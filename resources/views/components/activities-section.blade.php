{{-- Toutes les activités en cartes fixes. La section disparaît quand aucune n'est affichée. --}}
@props(['eyebrow', 'title'])

@if ($activities->isNotEmpty())
    <section {{ $attributes->class('rts-service-area rts-section-gap') }}>
        <div class="container">
            <x-section-title :eyebrow="$eyebrow" :title="$title" variant="two" center />
            <div class="rts-service-wrapper-three">
                <div class="row g-4 justify-content-center">
                    @foreach ($activities as $activity)
                        <div class="col-xl-4 col-md-6">
                            <x-round-card :icon="$activity->icon->value" :title="$activity->title" :text="$activity->text" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

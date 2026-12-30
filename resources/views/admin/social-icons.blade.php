<x-admin.layout title="Réseaux sociaux" intro="Les adresses de vos pages, puis la taille des icônes sur le site.">
    {{-- L’aperçu reprend les icônes du site, absentes du thème de l’administration --}}
    <link rel="stylesheet" href="{{ asset('theme/assets/css/plugins/fontawesome-6.css') }}">

    <x-admin.form-errors />

    <form action="{{ route('admin.social-icons.update') }}" method="POST">
        @csrf
        @method('PUT')

        <section class="card card-pad mb-3">
            <h2 class="form-section-title">Liens</h2>
            <p class="form-section-desc">Collez l’adresse complète de chaque page. Un champ vide retire l’icône du site.</p>
            <div class="row gx-3">
                @foreach ($networks as $network)
                    <div class="col-md-6"><x-admin.field :name="$network->value" :label="$network->label()" type="url" :value="$links[$network->value]" maxlength="255" placeholder="https://" /></div>
                @endforeach
            </div>
        </section>

        @foreach ($placements as $placement)
            <x-admin.size-field :placement="$placement" :size="$sizes[$placement->value]" label="Taille des icônes">
                <div class="social-preview" aria-hidden="true">
                    @foreach ($networks as $network)
                        @if ($links[$network->value])
                            <span><i class="fa-brands {{ $network->icon() }}"></i></span>
                        @endif
                    @endforeach
                </div>
            </x-admin.size-field>
        @endforeach

        <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Enregistrer</button>
    </form>
</x-admin.layout>

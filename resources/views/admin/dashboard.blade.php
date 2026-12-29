@php($busiestMonth = max(1, $months->max('total')))
@php($busiestCategory = max(1, $categories->max('total')))

<x-admin.layout title="Tableau de bord" intro="Ce qui se passe sur le site aujourd’hui.">
    <x-slot:actions>
        <span class="date-chip d-none d-sm-inline-flex"><i class="bi bi-calendar3" aria-hidden="true"></i>{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span>
    </x-slot:actions>

    <section class="row g-3 mb-4" aria-label="Chiffres clés">
        <x-admin.kpi icon="bi-newspaper" label="Articles en ligne" :value="$publishedCount" :href="route('admin.articles.index', ['statut' => 'publie'])">Visibles sur le site</x-admin.kpi>
        <x-admin.kpi icon="bi-pencil-square" label="Brouillons" :value="$draftCount" :href="route('admin.articles.index', ['statut' => 'brouillon'])">{{ $scheduledCount }} {{ $scheduledCount > 1 ? 'programmés' : 'programmé' }}</x-admin.kpi>
        <x-admin.kpi icon="bi-envelope" label="Messages non lus" :value="$unreadCount" :href="route('admin.messages.index', ['statut' => 'non-lu'])">{{ $toHandleCount }} à traiter en tout</x-admin.kpi>
        <x-admin.kpi icon="bi-file-earmark-text" label="Articles sans texte" :value="$withoutBodyCount" :href="route('admin.articles.index', ['sans-texte' => 1])">Seul le résumé est affiché</x-admin.kpi>
    </section>

    <section class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card card-pad h-100">
                <div class="card-title-row"><h2>Articles publiés par mois</h2><span class="cell-sub">12 derniers mois</span></div>
                <ol class="month-chart">
                    @foreach ($months as $month)
                        <li title="{{ $month['label'] }} : {{ $month['total'] }}">
                            <span class="month-chart__plot" aria-hidden="true">
                                <span class="month-chart__bar" style="height: {{ round($month['total'] / $busiestMonth * 100, 1) }}%"><span class="month-chart__value">{{ $month['total'] }}</span></span>
                            </span>
                            <span class="month-chart__label" aria-hidden="true">{{ $month['short'] }}</span>
                            <span class="visually-hidden">{{ $month['label'] }} : {{ $month['total'] }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-pad h-100">
                <div class="card-title-row"><h2>Articles par rubrique</h2></div>
                <ul class="category-list">
                    @foreach ($categories as $row)
                        <li>
                            <a href="{{ route('admin.articles.index', ['categorie' => $row['category']->value]) }}"><span>{{ $row['category']->label() }}</span><strong>{{ $row['total'] }}</strong></a>
                            <span class="category-list__track" aria-hidden="true"><span style="width: {{ round($row['total'] / $busiestCategory * 100, 1) }}%"></span></span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="row g-3">
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-title-row card-pad mb-0 pb-2"><h2>Derniers messages</h2><a class="small fw-semibold" href="{{ route('admin.messages.index') }}">Tout voir</a></div>
                @forelse ($latestMessages as $message)
                    <a class="recent-row" href="{{ route('admin.messages.show', $message) }}">
                        <x-admin.avatar :name="$message->name" />
                        <span class="min-w-0 flex-grow-1">
                            <span class="cell-main d-block text-truncate">{{ $message->name }}</span>
                            <span class="cell-sub d-block text-truncate">{{ $message->subject->label() }}, {{ $message->created_at->locale('fr')->diffForHumans() }}</span>
                        </span>
                        <x-admin.status :status="$message->status()" />
                    </a>
                @empty
                    <x-admin.empty-state icon="bi-inbox" title="Aucun message">Les demandes envoyées depuis la page Contact arriveront ici.</x-admin.empty-state>
                @endforelse
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-title-row card-pad mb-0 pb-2"><h2>Derniers articles modifiés</h2><a class="small fw-semibold" href="{{ route('admin.articles.index') }}">Tout voir</a></div>
                @forelse ($latestArticles as $article)
                    <a class="recent-row" href="{{ route('admin.articles.edit', $article) }}">
                        <x-admin.article-thumb :article="$article" />
                        <span class="min-w-0 flex-grow-1">
                            <span class="cell-main d-block text-truncate">{{ $article->title }}</span>
                            <span class="cell-sub d-block text-truncate">{{ $article->category->label() }}</span>
                        </span>
                        <x-admin.status :status="$article->status()" />
                    </a>
                @empty
                    <x-admin.empty-state icon="bi-newspaper" title="Aucun article">Écrivez le premier article du site.</x-admin.empty-state>
                @endforelse
            </div>
        </div>
    </section>
</x-admin.layout>

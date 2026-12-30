@props(['unreadCount', 'logoSize'])

<aside class="sidebar" id="sidebar" aria-label="Administration">
    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}" style="--logo-size: {{ $logoSize }}px">
        <img class="sidebar-logo" src="{{ asset('images/logo.jpg') }}" width="{{ $logoSize }}" height="{{ $logoSize }}" alt="FIPME, tableau de bord">
    </a>

    <nav class="sidebar-nav" aria-label="Menu principal">
        <x-admin.nav-link route="admin.dashboard" icon="bi-speedometer2" label="Tableau de bord" />

        <div class="nav-heading">Contenus</div>
        <x-admin.nav-link route="admin.articles.index" active="admin.articles.*" icon="bi-newspaper" label="Articles" />
        <x-admin.nav-link route="admin.slides.index" active="admin.slides.*" icon="bi-images" label="Slides" />
        <x-admin.nav-link route="admin.news-flashes.index" active="admin.news-flashes.*" icon="bi-megaphone" label="Flash infos" />
        <x-admin.nav-link route="admin.activities.index" active="admin.activities.*" icon="bi-grid" label="Activités" />
        <x-admin.nav-link route="admin.events.index" active="admin.events.*" icon="bi-calendar-event" label="Événements" />
        <x-admin.nav-link route="admin.documents.index" active="admin.documents.*" icon="bi-file-earmark-text" label="Documents" />
        <x-admin.nav-link route="admin.job-offers.index" active="admin.job-offers.*" icon="bi-briefcase" label="Offres d’emploi" />
        <x-admin.nav-link route="admin.messages.index" active="admin.messages.*" icon="bi-envelope" label="Messages reçus" :badge="$unreadCount" badge-label="non lus" />

        <div class="nav-heading">Réglages</div>
        <x-admin.nav-link route="admin.users.index" active="admin.users.*" icon="bi-people" label="Administrateurs" />
        <x-admin.nav-link route="admin.logo.edit" active="admin.logo.*" icon="bi-image" label="Logo" />
        <x-admin.nav-link route="admin.social-icons.edit" active="admin.social-icons.*" icon="bi-share" label="Réseaux sociaux" />
        <x-admin.nav-link route="admin.account.edit" active="admin.account.*" icon="bi-person-gear" label="Mon compte" />

        <div class="nav-heading">Site public</div>
        <a class="nav-link-item" href="{{ route('home') }}" target="_blank" rel="noopener" title="Voir le site">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span class="nav-label">Voir le site</span>
        </a>
    </nav>
</aside>

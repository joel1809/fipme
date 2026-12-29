@props(['unreadCount'])

<aside class="sidebar" id="sidebar" aria-label="Administration">
    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}">
        <span class="sidebar-brand-icon"><img src="{{ asset('images/logo.jpg') }}" width="36" height="36" alt=""></span>
        <span class="sidebar-brand-text">FIPME</span>
    </a>

    <nav class="sidebar-nav" aria-label="Menu principal">
        <x-admin.nav-link route="admin.dashboard" icon="bi-speedometer2" label="Tableau de bord" />

        <div class="nav-heading">Contenus</div>
        <x-admin.nav-link route="admin.articles.index" active="admin.articles.*" icon="bi-newspaper" label="Articles" />
        <x-admin.nav-link route="admin.events.index" active="admin.events.*" icon="bi-calendar-event" label="Événements" />
        <x-admin.nav-link route="admin.documents.index" active="admin.documents.*" icon="bi-file-earmark-text" label="Documents" />
        <x-admin.nav-link route="admin.job-offers.index" active="admin.job-offers.*" icon="bi-briefcase" label="Offres d’emploi" />
        <x-admin.nav-link route="admin.messages.index" active="admin.messages.*" icon="bi-envelope" label="Messages reçus" :badge="$unreadCount" badge-label="non lus" />

        <div class="nav-heading">Réglages</div>
        <x-admin.nav-link route="admin.users.index" active="admin.users.*" icon="bi-people" label="Administrateurs" />
        <x-admin.nav-link route="admin.account.edit" active="admin.account.*" icon="bi-person-gear" label="Mon compte" />

        <div class="nav-heading">Site public</div>
        <a class="nav-link-item" href="{{ route('home') }}" target="_blank" rel="noopener" title="Voir le site">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span class="nav-label">Voir le site</span>
        </a>
    </nav>
</aside>

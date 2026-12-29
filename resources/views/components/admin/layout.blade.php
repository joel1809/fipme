@props(['title', 'intro' => null, 'parent' => null, 'parentRoute' => null, 'actions' => null])

<!DOCTYPE html>
<html lang="fr" data-theme="light" data-bs-theme="light" data-sidebar="dark" data-sidebar-state="expanded">
<head>
    <x-admin.head :title="$title" />
</head>
<body>
    <a class="skip-link" href="#contenu">Aller au contenu</a>

    <x-admin.sidebar :unread-count="$unreadCount" :logo-size="$logoSize" />
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="app-main">
        <x-admin.topbar :unread-count="$unreadCount" :unread-messages="$unreadMessages" />

        <main class="app-content" id="contenu" tabindex="-1">
            @unless (request()->routeIs('admin.dashboard'))
                <nav aria-label="Fil d’Ariane">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
                        @if ($parent)
                            <li class="breadcrumb-item"><a href="{{ route($parentRoute) }}">{{ $parent }}</a></li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                    </ol>
                </nav>
            @endunless

            <div class="page-head">
                <div>
                    <h1 class="h4 mb-1">{{ $title }}</h1>
                    @if ($intro)
                        <p class="text-secondary mb-0">{{ $intro }}</p>
                    @endif
                </div>
                @if ($actions)
                    <div class="d-flex flex-wrap gap-2">{{ $actions }}</div>
                @endif
            </div>

            {{ $slot }}
        </main>

        <footer class="app-footer">
            <span>&copy; {{ now()->year }} FIPME</span>
            <a href="{{ route('home') }}">Retour au site</a>
        </footer>
    </div>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Confirmer la suppression</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body" id="confirmText"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" id="confirmButton">Supprimer</button>
                </div>
            </div>
        </div>
    </div>

    <x-admin.toast />
    <script src="{{ asset('dashboard/assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

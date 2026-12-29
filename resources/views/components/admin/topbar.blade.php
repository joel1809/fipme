@props(['unreadCount', 'unreadMessages'])

@php($user = auth()->user())

<header class="app-header">
    <button class="icon-btn toggle-btn" id="sidebarToggle" type="button" aria-label="Ouvrir ou réduire le menu" aria-controls="sidebar">
        <i class="bi bi-list fs-4" aria-hidden="true"></i>
    </button>

    <form class="header-search d-none d-md-block" action="{{ route('admin.articles.index') }}" method="GET" role="search">
        <i class="bi bi-search search-icon" aria-hidden="true"></i>
        <input type="search" class="form-control ps-5" name="q" placeholder="Rechercher un article" aria-label="Rechercher un article">
    </form>

    <div class="ms-auto d-flex align-items-center gap-1">
        <a class="btn btn-primary btn-sm d-flex align-items-center gap-1 me-1" href="{{ route('admin.articles.create') }}">
            <i class="bi bi-plus-lg" aria-hidden="true"></i><span class="topbar-label">Nouvel article</span>
        </a>

        <button class="icon-btn" id="themeToggle" type="button" aria-label="Passer du mode clair au mode sombre">
            <i class="bi bi-moon-stars" aria-hidden="true"></i>
        </button>

        <div class="dropdown">
            <button class="icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Messages non lus : {{ $unreadCount }}">
                <i class="bi bi-bell" aria-hidden="true"></i>
                @if ($unreadCount)
                    <span class="notif-dot"></span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end notice-menu p-0">
                <div class="notice-head"><strong>Messages non lus</strong><span class="cell-sub">{{ $unreadCount }}</span></div>
                @forelse ($unreadMessages as $message)
                    <a href="{{ route('admin.messages.show', $message) }}" class="notice-item unread">
                        <span class="thumb"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                        <span class="min-w-0">
                            <span class="cell-main d-block text-truncate">{{ $message->name }}</span>
                            <span class="cell-sub d-block text-truncate">{{ $message->subject->label() }}</span>
                            <span class="timeline-time">{{ $message->created_at->locale('fr')->diffForHumans() }}</span>
                        </span>
                    </a>
                @empty
                    <p class="cell-sub text-center p-4 mb-0">Vous avez tout lu.</p>
                @endforelse
                <a href="{{ route('admin.messages.index') }}" class="notice-foot">Tous les messages</a>
            </div>
        </div>

        <div class="dropdown ms-1">
            <button class="profile-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu du compte">
                <x-admin.avatar :name="$user->name" />
                <span class="d-none d-lg-block text-start">
                    <span class="cell-main d-block">{{ $user->name }}</span>
                    <span class="cell-sub d-block">Administrateur</span>
                </span>
                <i class="bi bi-chevron-down d-none d-lg-block small" aria-hidden="true"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end profile-menu">
                <li class="px-3 py-2">
                    <div class="cell-main">{{ $user->name }}</div>
                    <div class="cell-sub">{{ $user->email }}</div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('admin.account.edit') }}"><i class="bi bi-person-gear me-2" aria-hidden="true"></i>Mon compte</a></li>
                <li>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Se déconnecter</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

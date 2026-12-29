<!DOCTYPE html>
<html lang="fr" data-theme="light" data-bs-theme="light">
<head>
    <x-admin.head title="Connexion" />
</head>
<body>
    <div class="auth-page">
        <aside class="auth-aside">
            <div class="auth-brand"><img src="{{ asset('images/logo.jpg') }}" width="56" height="56" alt=""><span>FIPME</span></div>
            <div>
                <p class="auth-title">{{ config('fipme.site.slogan') }}</p>
                <p class="mb-0">{{ config('fipme.site.legal_name') }}</p>
            </div>
            <div class="small">&copy; {{ now()->year }} FIPME</div>
        </aside>
        <main class="auth-main">
            <div class="auth-card">
                <img class="d-lg-none mb-4 auth-logo" src="{{ asset('images/logo.jpg') }}" width="64" height="64" alt="FIPME">
                <h1 class="h3 mb-1">Administration</h1>
                <p class="text-secondary mb-4">Connectez-vous pour gérer le site.</p>
                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <x-admin.field name="email" label="Adresse e-mail" type="email" required autocomplete="username" autofocus />
                    <x-admin.field name="password" label="Mot de passe" type="password" required autocomplete="current-password" />
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                        <label class="form-check-label" for="remember">Rester connecté sur cet appareil</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>Se connecter</button>
                </form>
                <p class="text-center mt-4 mb-0"><a href="{{ route('home') }}">Retour au site</a></p>
            </div>
        </main>
    </div>
    <x-admin.toast />
    <script src="{{ asset('dashboard/assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

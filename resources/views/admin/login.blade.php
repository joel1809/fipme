<!DOCTYPE html>
<html lang="fr" data-theme="light" data-bs-theme="light">
<head>
    <x-admin.head title="Connexion" />
</head>
<body>
    <main class="auth-page">
        <a class="auth-logo" href="{{ route('home') }}" style="--logo-size: {{ $logoSize }}px"><img src="{{ asset('images/logo.jpg') }}" width="{{ $logoSize }}" height="{{ $logoSize }}" alt="FIPME, retour au site"></a>
        <div class="auth-card">
            <div class="auth-head">
                <h1>Connectez-vous à votre compte</h1>
            </div>
            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <x-admin.field name="email" label="Adresse e-mail" type="email" placeholder="email@exemple.com" required autocomplete="username" autofocus />
                <x-admin.field name="password" label="Mot de passe" type="password" placeholder="Mot de passe" required autocomplete="current-password" />
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                    <label class="form-check-label" for="remember">Rester connecté sur cet appareil</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Se connecter</button>
            </form>
        </div>
        <p class="auth-foot"><a href="{{ route('home') }}">Retour au site</a></p>
    </main>
    <x-admin.toast />
    <script src="{{ asset('dashboard/assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

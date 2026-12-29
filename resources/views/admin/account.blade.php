<x-admin.layout title="Mon compte">
    <div class="row g-3">
        <div class="col-lg-6">
            <form class="card card-pad h-100" action="{{ route('admin.account.update') }}" method="POST">
                @csrf
                @method('PUT')
                <h2 class="form-section-title mb-3">Profil</h2>
                <x-admin.field name="name" label="Nom complet" :value="$user->name" required maxlength="120" autocomplete="name" />
                <x-admin.field name="email" label="Adresse e-mail" type="email" :value="$user->email" required maxlength="160" autocomplete="username" hint="Elle sert à vous connecter." />
                <div><button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Enregistrer</button></div>
            </form>
        </div>
        <div class="col-lg-6">
            <form class="card card-pad h-100" action="{{ route('admin.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <h2 class="form-section-title mb-3">Mot de passe</h2>
                <x-admin.field name="current_password" label="Mot de passe actuel" type="password" required autocomplete="current-password" />
                <x-admin.field name="password" label="Nouveau mot de passe" type="password" required minlength="12" maxlength="72" autocomplete="new-password" hint="12 caractères au moins." />
                <x-admin.field name="password_confirmation" label="Le même mot de passe" type="password" required minlength="12" maxlength="72" autocomplete="new-password" />
                <div><button type="submit" class="btn btn-primary"><i class="bi bi-key me-1" aria-hidden="true"></i>Changer le mot de passe</button></div>
            </form>
        </div>
    </div>
</x-admin.layout>

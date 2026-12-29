<x-admin.layout title="Nouvel administrateur" parent="Administrateurs" parent-route="admin.users.index">
    <form class="form-narrow" action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <section class="card card-pad">
            <x-admin.field name="name" label="Nom complet" required maxlength="120" autocomplete="off" />
            <x-admin.field name="email" label="Adresse e-mail" type="email" required maxlength="160" autocomplete="off" hint="Elle sert à se connecter." />
            <x-admin.field name="password" label="Mot de passe provisoire" type="password" required minlength="12" maxlength="72" autocomplete="new-password" hint="12 caractères au moins. Le site n’envoie pas d’e-mail : transmettez-le vous-même, puis demandez à la personne de le changer." />
            <x-admin.field name="password_confirmation" label="Le même mot de passe" type="password" required minlength="12" maxlength="72" autocomplete="new-password" />
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Créer le compte</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </section>
    </form>
</x-admin.layout>

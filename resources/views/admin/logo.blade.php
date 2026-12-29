<x-admin.layout title="Logo" intro="Déplacez un curseur : l’aperçu montre le logo à sa taille réelle.">
    <x-admin.form-errors />

    <form action="{{ route('admin.logo.update') }}" method="POST">
        @csrf
        @method('PUT')

        @foreach ($placements as $placement)
            <x-admin.logo-size :placement="$placement" :size="$sizes[$placement->value]" />
        @endforeach

        <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Enregistrer</button>
    </form>
</x-admin.layout>

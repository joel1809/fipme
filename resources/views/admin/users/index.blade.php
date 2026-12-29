<x-admin.layout title="Administrateurs" intro="Les personnes qui peuvent se connecter et tout modifier ici.">
    <x-slot:actions>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nouvel administrateur</a>
    </x-slot:actions>

    <div class="card">
        <div class="table-responsive">
            <table class="table data-table">
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">Adresse e-mail</th>
                        <th scope="col">Compte créé le</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2"><x-admin.avatar class="sm" :name="$user->name" /><span class="cell-main">{{ $user->name }}</span></div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}</td>
                            <td>
                                <div class="d-flex justify-content-end">
                                    @if ($user->is(auth()->user()))
                                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.account.edit') }}">Mon compte</a>
                                    @else
                                        <x-admin.delete-button compact :action="route('admin.users.destroy', $user)" :label="'Supprimer le compte de '.$user->name" :confirm="$user->name.' ne pourra plus se connecter à l’administration.'" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links('components.admin.pagination') }}
    </div>
</x-admin.layout>

@php($isFiltered = $search !== '' || $subject || $status)

<x-admin.layout title="Messages reçus" intro="Les demandes envoyées depuis les formulaires du site.">
    <div class="card">
        <form class="table-toolbar" action="{{ route('admin.messages.index') }}" method="GET" role="search">
            <div class="search-box">
                <i class="bi bi-search search-icon" aria-hidden="true"></i>
                <input type="search" class="form-control form-control-sm ps-5" name="q" value="{{ $search }}" placeholder="Nom, e-mail ou texte" aria-label="Rechercher dans les messages">
            </div>
            <x-admin.filter name="statut" label="Tous les états" :options="App\Enums\ContactMessageStatus::cases()" :selected="$status" />
            <x-admin.filter name="objet" label="Tous les objets" :options="App\Enums\ContactSubject::cases()" :selected="$subject" />
            <button type="submit" class="btn btn-outline-primary btn-sm">Filtrer</button>
            @if ($isFiltered)
                <a class="small" href="{{ route('admin.messages.index') }}">Tout afficher</a>
            @endif
        </form>

        @if ($messages->isEmpty())
            <x-admin.empty-state icon="bi-inbox" title="Aucun message">{{ $isFiltered ? 'Aucun message ne correspond à ces filtres.' : 'Les demandes envoyées depuis la page Contact arriveront ici.' }}</x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th scope="col">De</th>
                            <th scope="col">Objet</th>
                            <th scope="col">Message</th>
                            <th scope="col">Reçu le</th>
                            <th scope="col">État</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $message)
                            <tr @class(['is-unread' => $message->read_at === null])>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <x-admin.avatar class="sm" :name="$message->name" />
                                        <div>
                                            <a class="cell-main" href="{{ route('admin.messages.show', $message) }}">{{ $message->name }}</a>
                                            <div class="cell-sub">{{ $message->organization ?: $message->email }}</div>
                                            <div class="d-sm-none mt-1"><x-admin.status :status="$message->status()" /></div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $message->subject->label() }}</td>
                                <td><span class="message-extract">{{ $message->message }}</span></td>
                                <td>{{ $message->created_at->locale('fr')->isoFormat('D MMM YYYY, HH:mm') }}</td>
                                <td><x-admin.status :status="$message->status()" /></td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.messages.show', $message) }}" aria-label="Lire le message de {{ $message->name }}">Lire</a>
                                        <x-admin.delete-button compact :action="route('admin.messages.destroy', $message)" :label="'Supprimer le message de '.$message->name" :confirm="'Le message de '.$message->name.' sera supprimé définitivement.'" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $messages->links('components.admin.pagination') }}
        @endif
    </div>
</x-admin.layout>

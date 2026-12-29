@php($isHandled = $message->status() === App\Enums\ContactMessageStatus::Handled)

<x-admin.layout :title="'Message de '.$message->name" parent="Messages reçus" parent-route="admin.messages.index">
    <x-slot:actions>
        <x-admin.delete-button :action="route('admin.messages.destroy', $message)" label="Supprimer" :confirm="'Le message de '.$message->name.' sera supprimé définitivement.'" />
    </x-slot:actions>

    <div class="row g-3">
        <div class="col-lg-8">
            <article class="card card-pad h-100">
                <div class="card-title-row"><h2>{{ $message->subject->label() }}</h2><x-admin.status :status="$message->status()" /></div>
                <p class="message-body">{{ $message->message }}</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-primary" href="mailto:{{ $message->email }}?subject={{ rawurlencode('FIPME : '.$message->subject->label()) }}"><i class="bi bi-reply me-1" aria-hidden="true"></i>Répondre par e-mail</a>
                    <x-admin.message-status :message="$message" :status="$isHandled ? App\Enums\ContactMessageStatus::Read : App\Enums\ContactMessageStatus::Handled" :icon="$isHandled ? 'bi-arrow-counterclockwise' : 'bi-check2'" :label="$isHandled ? 'Rouvrir' : 'Marquer comme traité'" />
                    <x-admin.message-status :message="$message" :status="App\Enums\ContactMessageStatus::Unread" icon="bi-envelope" label="Marquer comme non lu" />
                </div>
            </article>
        </div>
        <div class="col-lg-4">
            <section class="card card-pad h-100">
                <div class="card-title-row"><h2>Coordonnées</h2></div>
                <ul class="info-list">
                    <li><span>Nom</span><strong>{{ $message->name }}</strong></li>
                    @if ($message->organization)
                        <li><span>Organisation</span><strong>{{ $message->organization }}</strong></li>
                    @endif
                    <li><span>E-mail</span><strong><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></strong></li>
                    @if ($message->phone)
                        <li><span>Téléphone</span><strong><a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}">{{ $message->phone }}</a></strong></li>
                    @endif
                    <li><span>Reçu le</span><strong>{{ $message->created_at->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}</strong></li>
                    @if ($message->handled_at)
                        <li><span>Traité le</span><strong>{{ $message->handled_at->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}</strong></li>
                    @endif
                </ul>
            </section>
        </div>
    </div>
</x-admin.layout>

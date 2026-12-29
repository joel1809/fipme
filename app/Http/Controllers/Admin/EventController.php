<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Document;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->limit(100, '')->toString();

        $events = Event::query()
            ->with('document')
            ->when($search !== '', fn (Builder $query) => $query->search($search))
            ->newest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.events.index', ['events' => $events, 'search' => $search]);
    }

    public function create(): View
    {
        return $this->form(new Event);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        Event::create($request->eventAttributes());

        return $this->redirectToList('L’événement a été créé.');
    }

    public function edit(Event $event): View
    {
        return $this->form($event);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->eventAttributes());

        return $this->redirectToList('L’événement a été enregistré.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return $this->redirectToList('L’événement a été supprimé.');
    }

    private function form(Event $event): View
    {
        return view('admin.events.form', [
            'event' => $event,
            'documents' => Document::query()->whereNotNull('path')->newest()->pluck('title', 'id'),
        ]);
    }

    private function redirectToList(string $message): RedirectResponse
    {
        return redirect()->route('admin.events.index')->with('status', $message);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;

class EventController extends Controller
{
    /**
     * The next event is highlighted. Without one, the most recent takes its place.
     */
    public function index(): View
    {
        $events = Event::query()->with('document')->newest()->get();

        $featured = $events
            ->filter(fn (Event $event): bool => $event->isUpcoming())
            ->sortBy(fn (Event $event): int => $event->lastDay()->getTimestamp())
            ->first() ?? $events->first();

        return view('pages.events', [
            'featured' => $featured,
            'events' => $events->reject(fn (Event $event): bool => $event->is($featured)),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()->with('document')->newest()->get();

        $featured = Event::featuredAmong($events);

        return view('pages.events', [
            'featured' => $featured,
            'events' => $events->reject(fn (Event $event): bool => $event->is($featured)),
        ]);
    }
}

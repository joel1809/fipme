<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Document;
use App\Models\Event;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $events = Event::query()->newest()->get();
        $featuredEvent = Event::featuredAmong($events);

        return view('home', [
            'featuredEvent' => $featuredEvent,
            'otherEvents' => $events->reject(fn (Event $event): bool => $event->is($featuredEvent))->take(3),
            'articles' => Article::query()->published()->newest()->limit(6)->get(),
            'publication' => Document::latestPublication(),
        ]);
    }
}

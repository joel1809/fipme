<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Article;
use App\Models\Document;
use App\Models\Event;
use App\Models\Slide;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'slides' => Slide::query()->visible()->ordered()->get(),
            'featuredEvent' => Event::featuredAmong(Event::query()->newest()->get()),
            'activities' => Activity::query()->visible()->ordered()->get(),
            'articles' => Article::query()->published()->newest()->limit(6)->get(),
            'publication' => Document::latestPublication(),
        ]);
    }
}

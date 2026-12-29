<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'articles' => Article::query()->published()->newest()->limit(6)->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $routes = collect(config('fipme.site.navigation'))
            ->flatMap(fn (array $item): array => $item['children'] ?? [$item])
            ->pluck('route')
            ->prepend('home')
            ->push('president.biography');

        return response()
            ->view('sitemap', [
                'routes' => $routes,
                'articles' => Article::query()->published()->newest()->get(['id', 'slug', 'updated_at', 'published_at']),
            ])
            ->header('Content-Type', 'application/xml');
    }
}

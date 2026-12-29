<?php

namespace App\Http\Controllers;

use App\Enums\ArticleCategory;
use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $category = $request->enum('categorie', ArticleCategory::class);

        $articles = Article::query()
            ->published()
            ->when($search !== '', fn (Builder $query) => $query->search($search))
            ->when($category, fn (Builder $query) => $query->where('category', $category))
            ->newest()
            ->paginate(9)
            ->withQueryString();

        return view('articles.index', [
            'articles' => $articles,
            'search' => $search,
            'category' => $category,
        ]);
    }

    /**
     * A draft or scheduled article is only visible to a signed-in administrator, as a preview.
     */
    public function show(Article $article): View
    {
        abort_unless($article->isPublished() || auth()->check(), 404);

        $article->published_at ??= now();

        return view('articles.show', [
            'article' => $article,
            'recentArticles' => Article::query()->published()->whereKeyNot($article->id)->newest()->limit(4)->get(),
        ]);
    }
}

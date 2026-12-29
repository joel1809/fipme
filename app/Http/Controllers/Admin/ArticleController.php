<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Support\Uploads;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $category = $request->enum('categorie', ArticleCategory::class);
        $status = $request->enum('statut', ArticleStatus::class);
        $withoutBody = $request->boolean('sans-texte');

        $articles = Article::query()
            ->when($search !== '', fn (Builder $query) => $query->search($search))
            ->when($category, fn (Builder $query) => $query->where('category', $category))
            ->when($status, fn (Builder $query) => $query->withStatus($status))
            ->when($withoutBody, fn (Builder $query) => $query->whereNull('body'))
            ->orderByRaw('published_at is null desc')
            ->newest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.articles.index', [
            'articles' => $articles,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'withoutBody' => $withoutBody,
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = new Article($request->articleAttributes());
        $article->image = Uploads::store($request->file('image'), 'articles');
        $article->save();

        return $this->redirectToForm($article, 'L’article a été créé.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', ['article' => $article]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $previousImage = $article->image;

        $article->fill($request->articleAttributes());

        if ($request->hasFile('image')) {
            $article->image = Uploads::store($request->file('image'), 'articles');
        } elseif ($request->boolean('remove_image')) {
            $article->image = null;
        }

        $article->save();

        if ($article->image !== $previousImage) {
            Uploads::delete($previousImage);
        }

        return $this->redirectToForm($article, 'L’article a été enregistré.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();
        Uploads::delete($article->image);

        return redirect()->route('admin.articles.index')->with('status', 'L’article a été supprimé.');
    }

    private function redirectToForm(Article $article, string $message): RedirectResponse
    {
        return redirect()->route('admin.articles.edit', $article)
            ->with('status', $message.' État : '.mb_strtolower($article->status()->label()).'.');
    }
}

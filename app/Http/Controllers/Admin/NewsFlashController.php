<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NewsFlashStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsFlashRequest;
use App\Models\NewsFlash;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsFlashController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->enum('statut', NewsFlashStatus::class);

        $flashes = NewsFlash::query()
            ->when($status, fn (Builder $query) => $query->withStatus($status))
            ->newest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.news-flashes.index', ['flashes' => $flashes, 'status' => $status]);
    }

    public function create(): View
    {
        return view('admin.news-flashes.form', ['flash' => new NewsFlash(['starts_on' => today()])]);
    }

    public function store(NewsFlashRequest $request): RedirectResponse
    {
        NewsFlash::create($request->validated());

        return $this->redirectToList('Le flash info a été ajouté.');
    }

    public function edit(NewsFlash $flash): View
    {
        return view('admin.news-flashes.form', ['flash' => $flash]);
    }

    public function update(NewsFlashRequest $request, NewsFlash $flash): RedirectResponse
    {
        $flash->update($request->validated());

        return $this->redirectToList('Le flash info a été enregistré.');
    }

    public function destroy(NewsFlash $flash): RedirectResponse
    {
        $flash->delete();

        return $this->redirectToList('Le flash info a été supprimé.');
    }

    private function redirectToList(string $message): RedirectResponse
    {
        return redirect()->route('admin.news-flashes.index')->with('status', $message);
    }
}

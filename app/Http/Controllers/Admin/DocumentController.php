<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DocumentRequest;
use App\Models\Document;
use App\Support\Uploads;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $category = $request->enum('categorie', DocumentCategory::class);
        $withoutFile = $request->boolean('sans-fichier');

        $documents = Document::query()
            ->when($search !== '', fn (Builder $query) => $query->search($search))
            ->when($category, fn (Builder $query) => $query->where('category', $category))
            ->when($withoutFile, fn (Builder $query) => $query->whereNull('path'))
            ->newest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.documents.index', [
            'documents' => $documents,
            'search' => $search,
            'category' => $category,
            'withoutFile' => $withoutFile,
        ]);
    }

    public function create(): View
    {
        return view('admin.documents.form', ['document' => new Document(['year' => now()->year])]);
    }

    public function store(DocumentRequest $request): RedirectResponse
    {
        Document::create([
            ...$request->safe()->only(['title', 'category', 'year']),
            'path' => Uploads::store($request->file('file'), 'documents'),
        ]);

        return $this->redirectToList('Le document a été ajouté.');
    }

    public function edit(Document $document): View
    {
        return view('admin.documents.form', ['document' => $document]);
    }

    public function update(DocumentRequest $request, Document $document): RedirectResponse
    {
        $previousPath = $document->path;

        $document->fill($request->safe()->only(['title', 'category', 'year']));

        if ($request->hasFile('file')) {
            $document->path = Uploads::store($request->file('file'), 'documents');
        } elseif ($request->boolean('remove_file')) {
            $document->path = null;
        }

        $document->save();

        if ($document->path !== $previousPath) {
            Uploads::delete($previousPath);
        }

        return $this->redirectToList('Le document a été enregistré.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $document->delete();
        Uploads::delete($document->path);

        return $this->redirectToList('Le document a été supprimé.');
    }

    private function redirectToList(string $message): RedirectResponse
    {
        return redirect()->route('admin.documents.index')->with('status', $message);
    }
}

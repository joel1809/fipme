<?php

namespace App\Http\Controllers;

use App\Enums\DocumentCategory;
use App\Models\Document;
use Illuminate\Contracts\View\View;

class DocumentController extends Controller
{
    public function index(): View
    {
        $documents = Document::query()->newest()->get()->groupBy(fn (Document $document): string => $document->category->value);

        return view('pages.library', [
            'groups' => collect(DocumentCategory::cases())
                ->filter(fn (DocumentCategory $category): bool => $documents->has($category->value))
                ->mapWithKeys(fn (DocumentCategory $category): array => [$category->label() => $documents->get($category->value)]),
            'publication' => Document::latestPublication(),
        ]);
    }
}

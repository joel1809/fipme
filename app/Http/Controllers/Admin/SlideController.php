<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SlideRequest;
use App\Models\Slide;
use App\Support\Uploads;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function index(): View
    {
        return view('admin.slides.index', ['slides' => Slide::query()->ordered()->get()]);
    }

    public function create(): View
    {
        return $this->form(new Slide(['is_visible' => true]));
    }

    public function store(SlideRequest $request): RedirectResponse
    {
        Slide::create([
            ...$request->safe()->except('image'),
            'image' => Uploads::store($request->file('image'), 'slides'),
            'position' => Slide::nextPosition(),
        ]);

        return $this->redirectToList('Le slide a été ajouté.');
    }

    public function edit(Slide $slide): View
    {
        return $this->form($slide);
    }

    public function update(SlideRequest $request, Slide $slide): RedirectResponse
    {
        $previousImage = $slide->image;

        $slide->fill($request->safe()->except('image'));

        if ($request->hasFile('image')) {
            $slide->image = Uploads::store($request->file('image'), 'slides');
        }

        $slide->save();

        if ($slide->image !== $previousImage) {
            Uploads::delete($previousImage);
        }

        return $this->redirectToList('Le slide a été enregistré.');
    }

    public function move(Request $request, Slide $slide): RedirectResponse
    {
        $request->validate(['position' => ['required', 'integer', 'min:1']]);

        $slide->moveTo($request->integer('position'));

        return $this->redirectToList('L’ordre des slides a été enregistré.');
    }

    public function destroy(Slide $slide): RedirectResponse
    {
        $slide->delete();
        Uploads::delete($slide->image);

        return $this->redirectToList('Le slide a été supprimé.');
    }

    private function form(Slide $slide): View
    {
        return view('admin.slides.form', [
            'slide' => $slide,
            'pages' => collect(config('fipme.site.navigation'))
                ->flatMap(fn (array $item): array => $item['children'] ?? [$item])
                ->mapWithKeys(fn (array $page): array => [route($page['route'], absolute: false) => $page['label']]),
        ]);
    }

    private function redirectToList(string $message): RedirectResponse
    {
        return redirect()->route('admin.slides.index')->with('status', $message);
    }
}

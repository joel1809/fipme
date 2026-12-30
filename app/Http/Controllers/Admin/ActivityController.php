<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ActivityIcon;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ActivityRequest;
use App\Models\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(): View
    {
        return view('admin.activities.index', ['activities' => Activity::query()->ordered()->get()]);
    }

    public function create(): View
    {
        return $this->form(new Activity(['icon' => ActivityIcon::Event, 'is_visible' => true]));
    }

    public function store(ActivityRequest $request): RedirectResponse
    {
        Activity::create([...$request->validated(), 'position' => Activity::nextPosition()]);

        return $this->redirectToList('L’activité a été ajoutée.');
    }

    public function edit(Activity $activity): View
    {
        return $this->form($activity);
    }

    public function update(ActivityRequest $request, Activity $activity): RedirectResponse
    {
        $activity->update($request->validated());

        return $this->redirectToList('L’activité a été enregistrée.');
    }

    public function move(Request $request, Activity $activity): RedirectResponse
    {
        $request->validate(['position' => ['required', 'integer', 'min:1']]);

        $activity->moveTo($request->integer('position'));

        return $this->redirectToList('L’ordre des activités a été enregistré.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return $this->redirectToList('L’activité a été supprimée.');
    }

    private function form(Activity $activity): View
    {
        return view('admin.activities.form', ['activity' => $activity, 'icons' => ActivityIcon::cases()]);
    }

    private function redirectToList(string $message): RedirectResponse
    {
        return redirect()->route('admin.activities.index')->with('status', $message);
    }
}

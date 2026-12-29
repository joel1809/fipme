<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JobOfferStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JobOfferRequest;
use App\Models\JobOffer;
use App\Support\Uploads;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JobOfferController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $status = $request->enum('statut', JobOfferStatus::class);

        $offers = JobOffer::query()
            ->when($search !== '', fn (Builder $query) => $query->search($search))
            ->when($status, fn (Builder $query) => $query->withStatus($status))
            ->newest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.job-offers.index', ['offers' => $offers, 'search' => $search, 'status' => $status]);
    }

    public function create(): View
    {
        return view('admin.job-offers.form', ['offer' => new JobOffer(['published_on' => today()])]);
    }

    public function store(JobOfferRequest $request): RedirectResponse
    {
        JobOffer::create([
            ...$request->safe()->except('file'),
            'path' => Uploads::store($request->file('file'), 'offres'),
        ]);

        return $this->redirectToList('L’offre a été ajoutée.');
    }

    public function edit(JobOffer $offer): View
    {
        return view('admin.job-offers.form', ['offer' => $offer]);
    }

    public function update(JobOfferRequest $request, JobOffer $offer): RedirectResponse
    {
        $previousPath = $offer->path;

        $offer->fill($request->safe()->except('file'));
        $offer->path = Uploads::store($request->file('file'), 'offres') ?? $previousPath;
        $offer->save();

        if ($offer->path !== $previousPath) {
            Uploads::delete($previousPath);
        }

        return $this->redirectToList('L’offre a été enregistrée.');
    }

    public function destroy(JobOffer $offer): RedirectResponse
    {
        $offer->delete();
        Uploads::delete($offer->path);

        return $this->redirectToList('L’offre a été supprimée.');
    }

    private function redirectToList(string $message): RedirectResponse
    {
        return redirect()->route('admin.job-offers.index')->with('status', $message);
    }
}

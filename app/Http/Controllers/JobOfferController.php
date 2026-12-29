<?php

namespace App\Http\Controllers;

use App\Enums\JobOfferStatus;
use App\Models\JobOffer;
use Illuminate\Contracts\View\View;

class JobOfferController extends Controller
{
    public function index(): View
    {
        return view('pages.jobs', [
            'openOffers' => JobOffer::query()->withStatus(JobOfferStatus::Open)->newest()->get(),
            'closedOffers' => JobOffer::query()->withStatus(JobOfferStatus::Closed)->newest()->get(),
        ]);
    }
}

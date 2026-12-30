<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SocialIconPlacement;
use App\Enums\SocialNetwork;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSocialIconsRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SocialIconsController extends Controller
{
    public function edit(): View
    {
        return view('admin.social-icons', [
            'networks' => SocialNetwork::cases(),
            'links' => Setting::socialLinks(),
            'placements' => SocialIconPlacement::cases(),
            'sizes' => Setting::sizes(SocialIconPlacement::class),
        ]);
    }

    public function update(UpdateSocialIconsRequest $request): RedirectResponse
    {
        Setting::saveSocialLinks($request->links());
        Setting::saveSizes(SocialIconPlacement::class, $request->sizes());

        return redirect()->route('admin.social-icons.edit')->with('status', 'Les réseaux sociaux ont été enregistrés.');
    }
}

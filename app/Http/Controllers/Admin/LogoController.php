<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LogoPlacement;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLogoRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class LogoController extends Controller
{
    public function edit(): View
    {
        return view('admin.logo', ['placements' => LogoPlacement::cases(), 'sizes' => Setting::sizes(LogoPlacement::class)]);
    }

    public function update(UpdateLogoRequest $request): RedirectResponse
    {
        Setting::saveSizes(LogoPlacement::class, $request->validated());

        return redirect()->route('admin.logo.edit')->with('status', 'La taille du logo a été enregistrée.');
    }
}

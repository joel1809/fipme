<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;

class PasswordController extends Controller
{
    /**
     * The "auth.session" middleware then signs out the account's other devices.
     */
    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update($request->safe()->only('password'));

        return redirect()->route('admin.account.edit')
            ->with('status', 'Votre mot de passe a été changé. Vos autres appareils sont déconnectés.');
    }
}

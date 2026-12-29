<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactMessageController extends Controller
{
    public function create(): View
    {
        return view('pages.contact');
    }

    /**
     * The message is stored first, so a mail server failure never loses it.
     */
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $contactMessage = ContactMessage::create($request->safe()->except('website'));

        rescue(fn () => Mail::to(config('fipme.site.contact.recipient'))->send(new ContactMessageReceived($contactMessage)));

        return redirect()->to(url()->previous().'#formulaire')
            ->with('status', 'Merci, votre message a bien été enregistré. Le secrétariat vous répondra dans les meilleurs délais.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactMessageStatus;
use App\Enums\ContactSubject;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $subject = $request->enum('objet', ContactSubject::class);
        $status = $request->enum('statut', ContactMessageStatus::class);

        $messages = ContactMessage::query()
            ->when($search !== '', fn (Builder $query) => $query->search($search))
            ->when($subject, fn (Builder $query) => $query->where('subject', $subject))
            ->when($status, fn (Builder $query) => $query->withStatus($status))
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'search' => $search,
            'subject' => $subject,
            'status' => $status,
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status() === ContactMessageStatus::Unread) {
            $message->moveTo(ContactMessageStatus::Read);
        }

        return view('admin.messages.show', ['message' => $message]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $request->validate(['statut' => ['required', Rule::enum(ContactMessageStatus::class)]]);

        $message->moveTo($request->enum('statut', ContactMessageStatus::class));

        return redirect()->route('admin.messages.index')
            ->with('status', 'Message de '.$message->name.' : '.mb_strtolower($message->status()->label()).'.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Le message a été supprimé.');
    }
}

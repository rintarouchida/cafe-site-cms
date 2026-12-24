<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContactStatusRequest;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Models\ShopSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Contact::class);

        $status = $request->enum('status', ContactStatus::class);

        return Inertia::render('admin/contacts/Index', [
            'contacts' => Contact::query()
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest()->latest('id')
                ->paginate(20)->withQueryString()
                ->through(fn (Contact $contact) => $contact->toSummary()),
            'status' => $status,
            'statuses' => ContactStatus::options(),
        ]);
    }

    public function show(Request $request, Contact $contact): Response
    {
        Gate::authorize('view', $contact);

        $shop = ShopSetting::current();

        return Inertia::render('admin/contacts/Show', [
            'contact' => [
                ...$contact->toSummary(),
                ...$contact->only(['email', 'phone', 'body']),
                'completed_at' => $contact->completed_at?->isoFormat('YYYY年M月D日 HH:mm'),
            ],
            'statuses' => ContactStatus::options(),
            'replies' => $contact->replies()->latest('id')->get()->map(fn (ContactReply $reply) => [
                ...$reply->only(['id', 'author_name', 'subject', 'body']),
                'sent' => $reply->sent_at !== null,
                'date' => ($reply->sent_at ?? $reply->created_at)->isoFormat('YYYY年M月D日 HH:mm'),
            ]),
            'replyDraft' => [
                'subject' => "お問い合わせの件({$shop->name})",
                'body' => "{$contact->name} 様\n\n",
                'signature' => $shop->mailSignature(),
                'token' => (string) Str::uuid(),
            ],
            'canDelete' => $request->user()?->can('delete', $contact) ?? false,
        ]);
    }

    public function update(UpdateContactStatusRequest $request, Contact $contact): RedirectResponse
    {
        $contact->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => '対応の状況を変更しました。']);

        return to_route('admin.contacts.show', $contact);
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        Gate::authorize('delete', $contact);

        $contact->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => '問い合わせを削除しました。']);

        return to_route('admin.contacts.index');
    }
}

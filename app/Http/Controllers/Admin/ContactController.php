<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContactStatusRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    private const string DATE_FORMAT = 'YYYY年M月D日 HH:mm';

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Contact::class);

        $status = $request->enum('status', ContactStatus::class);

        return Inertia::render('admin/contacts/Index', [
            'contacts' => Contact::query()
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest()->latest('id')
                ->paginate(20)->withQueryString()
                ->through(fn (Contact $contact) => $this->summary($contact)),
            'status' => $status,
            'statuses' => ContactStatus::options(),
        ]);
    }

    public function show(Request $request, Contact $contact): Response
    {
        Gate::authorize('view', $contact);

        return Inertia::render('admin/contacts/Show', [
            'contact' => [
                ...$this->summary($contact),
                ...$contact->only(['email', 'phone', 'body']),
                'completed_at' => $contact->completed_at?->isoFormat(self::DATE_FORMAT),
            ],
            'statuses' => ContactStatus::options(),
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

    /**
     * @return array<string, mixed>
     */
    private function summary(Contact $contact): array
    {
        return [
            ...$contact->only(['id', 'name', 'status']),
            'status_label' => $contact->status->label(),
            'created_at' => $contact->created_at->isoFormat(self::DATE_FORMAT),
            'notified' => $contact->notified_at !== null,
            'auto_replied' => $contact->auto_replied_at !== null,
        ];
    }
}

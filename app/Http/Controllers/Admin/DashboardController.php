<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactStatus;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('admin/Dashboard', [
            'newContactCount' => Contact::query()->where('status', ContactStatus::New)->count(),
            'contacts' => Contact::query()->latest()->latest('id')->limit(5)->get()
                ->map(fn (Contact $contact) => $contact->toSummary()),
            'posts' => Post::query()->latest('id')->limit(5)->get()
                ->map(fn (Post $post) => $post->toSummary()),
        ]);
    }
}

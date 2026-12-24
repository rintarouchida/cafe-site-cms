<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\ShopSetting;
use App\Services\ContactMailer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * 入力 → 確認 → 完了。入力内容はURLに載せず、暗号化したセッションに一時保存する。
 */
class ContactController extends Controller
{
    private const string DRAFT = 'contact_draft';

    private const string COMPLETED = 'contact_completed';

    public function create(Request $request): View
    {
        return view('public.contact.form', [
            'shop' => ShopSetting::current(),
            'draft' => $request->session()->get(self::DRAFT, []),
        ]);
    }

    public function check(ContactRequest $request): RedirectResponse
    {
        // 人には見えない欄に入力があれば、機械による送信とみなす。相手には気付かせない
        if ($request->filled('website')) {
            return $this->finish($request);
        }

        $request->session()->put(self::DRAFT, [
            ...$request->safe()->except('privacy'),
            'submission_token' => (string) Str::uuid(),
            'privacy_agreed_at' => now()->toDateTimeString(),
        ]);

        return to_route('contact.confirm');
    }

    public function confirm(Request $request): Response|RedirectResponse
    {
        $draft = $request->session()->get(self::DRAFT);

        if (! $draft) {
            return to_route('contact.create');
        }

        return response()
            ->view('public.contact.confirm', ['shop' => ShopSetting::current(), 'draft' => $draft])
            ->header('Cache-Control', 'no-store, private');
    }

    public function store(Request $request, ContactMailer $mailer): RedirectResponse
    {
        $token = $request->string('submission_token')->toString();

        // 二重送信。1回目で受け付けているため、同じ完了画面を見せる
        if (Str::isUuid($token) && Contact::query()->where('submission_token', $token)->exists()) {
            return $this->finish($request);
        }

        $draft = $request->session()->get(self::DRAFT);

        if (! $draft || ! hash_equals($draft['submission_token'], $token)) {
            return to_route('contact.create')->withErrors([
                'send' => '時間がたったなどの理由で、送信できませんでした。内容を確認して、もう一度お試しください。',
            ]);
        }

        try {
            $contact = Contact::create(Arr::only($draft, [
                'name', 'email', 'phone', 'body', 'submission_token', 'privacy_agreed_at',
            ]));
        } catch (UniqueConstraintViolationException) {
            // ほぼ同時に届いた二重送信
            return $this->finish($request);
        }

        $mailer->send($contact);

        return $this->finish($request);
    }

    public function complete(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has(self::COMPLETED)) {
            return to_route('contact.create');
        }

        return view('public.contact.complete', ['shop' => ShopSetting::current()]);
    }

    private function finish(Request $request): RedirectResponse
    {
        $request->session()->forget(self::DRAFT);

        return to_route('contact.complete')->with(self::COMPLETED, true);
    }
}

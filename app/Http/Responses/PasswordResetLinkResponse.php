<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;

/**
 * 登録の有無が分からないよう、送信しなかった場合も成功時と同じ文言を返す。
 */
class PasswordResetLinkResponse implements FailedPasswordResetLinkRequestResponse
{
    public function toResponse($request): RedirectResponse
    {
        return back()->with('status', trans(Password::RESET_LINK_SENT));
    }
}

<?php

namespace App\Http\Controllers\Api\V1\Authentication;

use App\Domains\Identity\Actions\Passwords\SendPasswordResetLink;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Authentication\ForgotPasswordRequest;
use App\Http\Resources\Support\MessageResource;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

/**
 * @tags Authentication
 */
class ForgotPasswordController extends Controller
{
    /**
     * Forgot Password.
     */
    public function __invoke(ForgotPasswordRequest $request, SendPasswordResetLink $resetLink)
    {
        $status = $resetLink->execute($request->toForgotPasswordDTO());

        if ($status !== Password::RESET_LINK_SENT) {
            throw ValidationException::withMessages([
                'email' => __('domains/auth/messages.reset_link_failed'),
            ]);
        }

        return new MessageResource(__('domains/auth/messages.reset_link_sent'));
    }
}

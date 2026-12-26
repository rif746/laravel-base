<?php

namespace App\Http\Controllers\Api\V1\Authentication;

use App\Domains\Identity\Actions\Authentication\IssueApiToken;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Authentication\LoginRequest;
use App\Http\Resources\Api\V1\Authentication\LoginResponse;
use App\Http\Resources\Support\SuccessResource;
use Exception;
use Illuminate\Validation\ValidationException;

/**
 * @tags Authentication
 */
class LoginController extends Controller
{
    /**
     * Login.
     *
     * @return SuccessResource<LoginResponse>
     */
    public function __invoke(LoginRequest $request, IssueApiToken $issueApiToken)
    {
        try {
            $auth = $issueApiToken->execute($request->toIssueApiTokenDTO());
        } catch (Exception $e) {
            throw ValidationException::withMessages([
                'email' => $e->getMessage(),
            ]);
        }

        $request->clearAuthenticationRateLimit();

        return new SuccessResource(new LoginResponse($auth));
    }
}

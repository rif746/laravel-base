<?php

namespace App\Http\Requests\Api\V1\Authentication;

use App\Domains\Identity\DTOs\Authentication\IssueApiTokenDTO;
use App\Http\Concerns\WithRateLimiting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    use WithRateLimiting;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => __('domains/identity/field.user.email'),
            'password' => __('domains/identity/field.user.password'),
        ];
    }

    public function toIssueApiTokenDTO(): IssueApiTokenDTO
    {
        $this->ensureIsNotRateLimited(
            keyIdentifier: 'email',
        );

        return new IssueApiTokenDTO(
            email: $this->post('email'),
            password: $this->post('password'),
            deviceName: $this->post('device_name'),
            ipAddress: $this->ip(),
            userAgent: $this->userAgent()
        );
    }

    public function clearAuthenticationRateLimit(): void
    {
        $this->clearRateLimiter('email');
    }
}

<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

class AuthService
{
    /**
     * Attempt to authenticate and return token details.
     *
     * @param array<string, string> $credentials
     * @return array{token: string, user: User}
     */
    public function login(array $credentials): array
    {
        $email = Str::lower($credentials['email']);
        $throttleKey = $this->throttleKey($email);

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw new TooManyRequestsHttpException(
                RateLimiter::availableIn($throttleKey),
                'Too many login attempts. Please try again later.'
            );
        }

        /** @var User|null $user */
        $user = User::query()->where('email', $email)->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 15 * 60);
            throw new AuthenticationException('Invalid credentials.');
        }

        if ($user->isSuspended()) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(403, 'Your account is suspended.');
        }

        RateLimiter::clear($throttleKey);

        $token = $user->createToken($credentials['device_name'] ?? 'api-token')->plainTextToken;

        return [
            'token' => $token,
            'user' => $user,
        ];
    }

    /**
     * Build a rate-limit key from the email + client IP.
     */
    private function throttleKey(string $email): string
    {
        $ip = request()->ip() ?? 'unknown';

        return sprintf('auth:login:%s:%s', $email, $ip);
    }
}


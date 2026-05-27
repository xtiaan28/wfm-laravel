<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;

class LoginForm extends Form
{
    #[Validate('required|string')]
    public string $username = '';

    #[Validate('required|string')]
    public string $password = '';

    #[Validate('boolean')]
    public bool $remember = false;

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $response = Http::asForm()->post(
            config('services.arcgis.token_url'),
            [
                'username' => $this->username,
                'password' => $this->password,
                'client' => 'requestip',
                'expiration' => 60,
                'f' => 'json',
            ]
        );

        if (! $response->ok()) {
            throw ValidationException::withMessages([
                'form.username' => 'No fue posible conectar con ArcGIS.',
            ]);
        }

        $data = $response->json();

        if (isset($data['error']) || ! isset($data['token'])) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'form.username' => 'Usuario o contraseña inválidos.',
            ]);
        }

        $fakeEmail = $this->username . '@arcgis.local';

        $user = User::firstOrCreate(
            ['email' => $fakeEmail],
            [
                'name' => $this->username,
                'password' => bcrypt(Str::random(40)),
            ]
        );

        Auth::login($user, $this->remember);

        session([
            'arcgis_token' => $data['token'],
            'arcgis_expires' => $data['expires'] ?? null,
            'arcgis_username' => $this->username,
        ]);

        RateLimiter::clear($this->throttleKey());
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'form.username' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->username).'|'.request()->ip());
    }
}

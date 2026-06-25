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

        $username = strtolower(trim($this->username));
        $usernameSafe = str_replace("'", "''", $username);

        $usernamePermiso = strtoupper(strtok($username, '@'));

        $response = Http::asForm()->post(config('services.arcgis.token_url'), [
            'username' => $username,
            'password' => $this->password,
            'client' => 'referer',
            'referer' => config('app.url'),
            'expiration' => 60,
            'f' => 'json',
        ]);

        if (! $response->ok()) {
            throw ValidationException::withMessages([
                'form.username' => 'No fue posible conectar con ArcGIS.',
            ]);
        }

        $data = $response->json();

        if (isset($data['error']) || empty($data['token'])) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'form.username' => 'Usuario o contraseña inválidos.',
            ]);
        }

        $accessResponse = Http::asForm()->post(config('services.arcgis.access_layer_url'), [
            'where' => "usuario = '{$usernameSafe}'",
            'outFields' => 'usuario,modulo,widget,insert_,delete_,update_,select_,plataforma,aplicacion,empresa',
            'returnGeometry' => 'false',
            'token' => $data['token'],
            'f' => 'json',
        ]);
        //dd($accessResponse->json());

        if (! $accessResponse->ok()) {
            throw ValidationException::withMessages([
                'form.username' => 'No fue posible consultar los accesos del usuario.',
            ]);
        }

        $accessData = $accessResponse->json();

        if (isset($accessData['error'])) {
            throw ValidationException::withMessages([
                'form.username' => $accessData['error']['message'] ?? 'Error consultando permisos en ArcGIS.',
            ]);
        }

        $features = $accessData['features'] ?? [];

        $permissions = collect($features)
            ->map(fn($feature) => $feature['attributes'] ?? [])
            ->filter(function ($permiso) {
                return strtoupper($permiso['plataforma'] ?? '') === 'WEB'
                    && strtoupper($permiso['aplicacion'] ?? '') === 'WFM';
            })
            ->values()
            ->toArray();

        if (count($permissions) === 0) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'form.username' => 'El usuario no tiene permisos para acceder a WFM.',
            ]);
        }

        $fakeEmail = $usernamePermiso . '@arcgis.local';

        $user = User::firstOrCreate(
            ['email' => $fakeEmail],
            [
                'name' => $usernamePermiso,
                'password' => bcrypt(Str::random(40)),
            ]
        );

        Auth::login($user, $this->remember);

        session([
            'arcgis_token' => $data['token'],
            'arcgis_expires' => $data['expires'] ?? null,
            'arcgis_username' => $username,
            'arcgis_permissions' => $permissions,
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
        return Str::transliterate(Str::lower(trim($this->username)) . '|' . request()->ip());
    }
}

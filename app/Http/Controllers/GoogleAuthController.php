<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (! is_string($clientId) || $clientId === '' || ! is_string($clientSecret) || $clientSecret === '') {
            return back()->withErrors([
                'google' => 'La connexion Google nécessite GOOGLE_CLIENT_ID et GOOGLE_CLIENT_SECRET dans le fichier .env.',
            ]);
        }

        $state = Str::random(48);
        $role = $request->query('role', 'buyer');
        $request->session()->put([
            'google_oauth_state' => $state,
            'google_oauth_role' => in_array($role, ['buyer', 'seller'], true) ? $role : 'buyer',
        ]);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ], '', '&', PHP_QUERY_RFC3986);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function callback(Request $request): RedirectResponse
    {
        $expectedState = $request->session()->pull('google_oauth_state');
        $receivedState = $request->query('state');

        if (! is_string($expectedState) || ! is_string($receivedState) || ! hash_equals($expectedState, $receivedState)) {
            return redirect()->route('login')->withErrors(['google' => 'La demande de connexion Google a expiré. Réessayez.']);
        }

        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors(['google' => 'La connexion Google a été annulée.']);
        }

        $code = $request->query('code');
        if (! is_string($code) || $code === '') {
            return redirect()->route('login')->withErrors(['google' => 'Google n’a pas renvoyé de code de connexion.']);
        }

        try {
            $tokenResponse = Http::asForm()
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(10)
                ->post('https://oauth2.googleapis.com/token', [
                    'code' => $code,
                    'client_id' => config('services.google.client_id'),
                    'client_secret' => config('services.google.client_secret'),
                    'redirect_uri' => $this->redirectUri(),
                    'grant_type' => 'authorization_code',
                ]);

            $accessToken = $tokenResponse->json('access_token');
            if (! $tokenResponse->successful() || ! is_string($accessToken) || $accessToken === '') {
                return redirect()->route('login')->withErrors(['google' => 'Google n’a pas pu confirmer la connexion. Réessayez.']);
            }

            $identityResponse = Http::withToken($accessToken)
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(10)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');
        } catch (ConnectionException) {
            return redirect()->route('login')->withErrors(['google' => 'Google ne répond pas pour le moment. Réessayez.']);
        }

        $identity = $identityResponse->json();
        if (! $identityResponse->successful()
            || ! is_array($identity)
            || ! filter_var($identity['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN)
            || ! is_string($identity['email'] ?? null)
            || filter_var($identity['email'], FILTER_VALIDATE_EMAIL) === false
        ) {
            return redirect()->route('login')->withErrors(['google' => 'Google n’a pas fourni une adresse email vérifiée.']);
        }

        $email = Str::lower(trim($identity['email']));
        $name = trim((string) ($identity['name'] ?? ''));
        $role = $request->session()->pull('google_oauth_role', 'buyer');
        $user = User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => $name !== '' ? mb_substr($name, 0, 255) : Str::before($email, '@'),
                'email_verified_at' => now(),
                'password' => Str::random(64),
                'role' => in_array($role, ['buyer', 'seller'], true) ? $role : 'buyer',
            ],
        );

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectAfterAuthentication();
    }

    private function redirectUri(): string
    {
        $redirectUri = config('services.google.redirect');

        return is_string($redirectUri) && $redirectUri !== ''
            ? $redirectUri
            : route('login.google.callback');
    }
}

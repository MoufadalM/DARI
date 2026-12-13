<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    use AuthorizesRequests;

    protected function redirectAfterAuthentication(): RedirectResponse
    {
        $response = redirect()->intended(route('dashboard'));
        $destinationPath = parse_url($response->getTargetUrl(), PHP_URL_PATH);
        $complaintCreationPath = parse_url(route('complaints.create'), PHP_URL_PATH);

        if ($destinationPath === $complaintCreationPath) {
            return redirect()->route('dashboard');
        }

        return $response;
    }
}

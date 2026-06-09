<?php
namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Pull locale from the URL segment, fall back to app locale, then 'en'
        $locale = $request->route('locale')
            ?? app()->getLocale()
            ?? 'en';

        return route('login', ['locale' => $locale]);
    }
}
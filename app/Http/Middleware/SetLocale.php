<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->route('locale', 'en');

        if (!array_key_exists($locale, config('immo.supported_locales'))) {
            $locale = 'en';
        }

        App::setLocale($locale);

        // Inject locale into every route() call automatically
        URL::defaults(['locale' => $locale]);

        // Remove locale from route parameters so it is never passed
        // positionally into controller methods (e.g. show(Property $property))
        $request->route()->forgetParameter('locale');

        return $next($request);
    }
}
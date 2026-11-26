<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->query->has('lang')) {
            $locale = $request->query('lang');

            if (is_string($locale) && in_array($locale, ['en', 'bn'], true)) {
                $request->session()->put('locale', $locale);

                $query = $request->except('lang');
                $url = $request->url().($query === [] ? '' : '?'.http_build_query($query));

                return redirect()->to($url);
            }
        }

        $locale = $request->session()->get('locale');

        if (! is_string($locale) || ! in_array($locale, ['en', 'bn'], true)) {
            $locale = $request->getPreferredLanguage(['en', 'bn']) ?? 'en';
            $request->session()->put('locale', $locale);
        }

        App::setLocale($locale);

        return $next($request);
    }
}

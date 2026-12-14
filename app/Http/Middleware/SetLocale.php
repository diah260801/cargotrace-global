<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Web\LocaleController;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->get('lang') ?? session('locale') ?? $request->header('X-Locale');

        if ($locale && in_array($locale, LocaleController::WORLD_LANGUAGES, true)) {
            session(['locale' => $locale]);
            App::setLocale(in_array($locale, ['en', 'id'], true) ? $locale : 'id');
        } elseif (session()->has('locale')) {
            $saved = session('locale');
            App::setLocale(in_array($saved, ['en', 'id'], true) ? $saved : 'id');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class LocaleController extends Controller
{
    public const WORLD_LANGUAGES = [
        'id', 'en', 'ms', 'zh-CN', 'zh-TW', 'ja', 'ko', 'ar', 'es', 'fr',
        'de', 'pt', 'ru', 'hi', 'th', 'vi', 'nl', 'it', 'tr', 'pl', 'uk',
        'bn', 'ur', 'fa', 'sv', 'no', 'da', 'fi', 'el', 'he', 'ro', 'cs',
        'hu', 'tl', 'sw', 'af', 'bg', 'hr', 'sk', 'sl', 'sr', 'et', 'lv',
        'lt', 'ka', 'hy', 'az', 'kk', 'uz', 'km', 'lo', 'my', 'ne', 'si',
        'ta', 'te', 'mr', 'gu', 'kn', 'ml', 'pa',
    ];

    public function switch(string $lang)
    {
        if (in_array($lang, self::WORLD_LANGUAGES, true)) {
            session(['locale' => $lang]);
        }

        return redirect()->back();
    }
}

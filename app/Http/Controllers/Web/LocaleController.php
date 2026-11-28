<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(string $lang)
    {
        if (in_array($lang, ['en', 'id'], true)) {
            session(['locale' => $lang]);
        }

        return redirect()->back();
    }
}

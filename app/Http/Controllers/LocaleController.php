<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, SetLocale::ALLOWED, true)) {
            abort(400);
        }

        session(['locale' => $locale]);

        if ($request->user()) {
            $request->user()->update(['preferred_language' => $locale]);
        }

        return back();
    }
}

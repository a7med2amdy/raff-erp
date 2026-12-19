<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SwitchLocaleController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, config('localization.supported', ['ar', 'en']), true)) {
            abort(404, __('validation.invalid_locale'));
        }

        $request->session()->put('locale', $locale);

        if ($request->user()) {
            $request->user()->forceFill(['locale' => $locale])->save();
        }

        app()->setLocale($locale);

        return redirect()->back();
    }
}

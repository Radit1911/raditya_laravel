<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function update(Request $request, string $locale): RedirectResponse
    {
        $request->session()->put('locale', $locale);

        if ($request->user()) {
            $request->user()->forceFill(['language' => $locale])->save();
        }

        app()->setLocale($locale);

        return back();
    }

    public function toggleTheme(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'theme' => ['required', 'in:dark,light'],
        ]);

        $request->user()->forceFill(['theme' => $validated['theme']])->save();

        return back();
    }
}

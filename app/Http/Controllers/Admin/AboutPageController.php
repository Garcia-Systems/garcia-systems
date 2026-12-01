<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutPageController extends Controller
{
    public function edit(): View
    {
        return view('admin.about.edit', ['page' => AboutPage::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        AboutPage::current()->update($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'intro' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ]));

        return redirect()->route('admin.about.edit')->with('status', 'About page updated.');
    }
}

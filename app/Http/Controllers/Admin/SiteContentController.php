<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SiteContentController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Content/Index', ['settings' => SiteContent::allSettings()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'announcement' => ['required', 'string', 'max:180'],
            'announcement_cta' => ['required', 'string', 'max:80'],
            'announcement_url' => ['required', 'string', 'max:255', 'regex:/^(\/|https?:\/\/)/'],
            'club_eyebrow' => ['required', 'string', 'max:80'],
            'club_title' => ['required', 'string', 'max:180'],
            'club_description' => ['required', 'string', 'max:600'],
            'club_button_label' => ['required', 'string', 'max:80'],
            'club_button_url' => ['required', 'string', 'max:255', 'regex:/^(\/|https?:\/\/)/'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'slides' => ['required', 'array', 'size:3'],
            'slides.*.eyebrow' => ['required', 'string', 'max:100'],
            'slides.*.title' => ['required', 'string', 'max:180'],
            'slides.*.description' => ['required', 'string', 'max:400'],
            'slides.*.image' => ['required', 'string', 'max:2048'],
            'slides.*.alt' => ['required', 'string', 'max:180'],
            'slides.*.cta' => ['required', 'string', 'max:80'],
            'slides.*.href' => ['required', 'string', 'max:255', 'regex:/^(\/|https?:\/\/)/'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data as $key => $value) {
                SiteContent::query()->updateOrCreate(
                    ['key' => $key],
                    ['value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $value],
                );
            }
        });
        SiteContent::forgetCache();

        return back()->with('success', 'Les contenus du site ont été mis à jour.');
    }
}

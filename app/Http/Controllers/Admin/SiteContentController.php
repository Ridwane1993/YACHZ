<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class SiteContentController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Content/Index', [
            'settings' => SiteContent::allSettings(),
            'copyGroups' => SiteContent::copyGroups(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [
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
            'slides.*.project_cta' => ['required', 'string', 'max:80'],
            'slides.*.href' => ['required', 'string', 'max:255', 'regex:/^(\/|https?:\/\/)/'],
            'uploads' => ['nullable', 'array'],
            'uploads.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'slide_uploads' => ['nullable', 'array'],
            'slide_uploads.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];

        $defaultCopy = SiteContent::defaults()['copy'];
        $submittedCopy = $request->input('copy', []);
        $copyValues = array_map(fn (string $key) => is_array($submittedCopy) ? ($submittedCopy[$key] ?? null) : null, array_keys($defaultCopy));
        $copyRules = [];

        foreach (array_keys($defaultCopy) as $index => $key) {
            $maxLength = str_ends_with($key, '_body') ? 20000 : 2000;
            $copyRules["copy_values.{$index}"] = ['required', 'string', "max:{$maxLength}"];
            if (str_ends_with($key, '_url') || str_ends_with($key, '_href')) {
                $copyRules["copy_values.{$index}"][] = 'regex:/^(\/|https?:\/\/)/';
            }
        }

        $data = $request->validate($rules);
        $copyValidator = Validator::make(['copy_values' => $copyValues], $copyRules);
        if ($copyValidator->fails()) {
            $errors = [];
            foreach ($copyValidator->errors()->messages() as $attribute => $messages) {
                $index = (int) substr($attribute, strrpos($attribute, '.') + 1);
                $key = array_keys($defaultCopy)[$index];
                $errors["copy.{$key}"] = $messages;
            }

            return back()->withErrors($errors)->withInput();
        }
        $validatedCopy = $copyValidator->validated()['copy_values'];
        $copy = array_combine(array_keys($defaultCopy), $validatedCopy);
        $slides = $data['slides'];
        $previousImages = [];

        foreach ($request->file('uploads', []) as $key => $file) {
            if (! in_array($key, SiteContent::imageCopyKeys(), true)) {
                continue;
            }
            $previousImages[] = $copy[$key];
            $copy[$key] = $this->storeSiteImage($file);
        }

        foreach ($request->file('slide_uploads', []) as $index => $file) {
            if (! isset($slides[$index])) {
                continue;
            }
            $previousImages[] = $slides[$index]['image'];
            $slides[$index]['image'] = $this->storeSiteImage($file);
        }

        DB::transaction(function () use ($data, $copy, $slides) {
            foreach (['announcement', 'announcement_cta', 'announcement_url', 'club_eyebrow', 'club_title', 'club_description', 'club_button_label', 'club_button_url', 'whatsapp_number'] as $key) {
                SiteContent::query()->updateOrCreate(
                    ['key' => $key],
                    ['value' => $data[$key] ?? ''],
                );
            }
            SiteContent::query()->updateOrCreate(
                ['key' => 'copy'],
                ['value' => json_encode($copy, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
            );
            SiteContent::query()->updateOrCreate(
                ['key' => 'slides'],
                ['value' => json_encode($slides, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
            );
        });

        SiteContent::forgetCache();
        $settings = SiteContent::allSettings();
        $remainingImages = array_merge(
            array_values($settings['copy']),
            array_column($settings['slides'], 'image'),
        );

        foreach ($previousImages as $image) {
            if (is_string($image) && str_starts_with($image, '/storage/') && ! in_array($image, $remainingImages, true)) {
                Storage::disk('public')->delete(substr($image, strlen('/storage/')));
            }
        }

        return back()->with('success', 'Les contenus du site ont été mis à jour.');
    }

    private function storeSiteImage(UploadedFile $file): string
    {
        $path = $file->store('site-content', 'public');
        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Impossible d’enregistrer une image du site.');
        }

        return '/storage/'.$path;
    }
}

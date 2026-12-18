<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ServiceRequestController extends Controller
{
    public function index(): Response
    {
        $copy = SiteContent::get('copy', SiteContent::defaults()['copy']);
        $offers = collect(range(1, 4))->map(fn (int $number) => [
            'title' => $copy["services_offer_{$number}_title"],
            'description' => $copy["services_offer_{$number}_description"],
        ])->all();

        return Inertia::render('Services/Index', [
            'services' => array_column($offers, 'title'),
            'offers' => $offers,
            'cities' => array_keys(config('yachz.delivery_zones')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', Rule::in(array_keys(config('yachz.delivery_zones')))],
            'service_type' => ['required', Rule::in($this->serviceTypes())],
            'project_description' => ['required', 'string', 'min:20', 'max:3000'],
        ]);

        ServiceRequest::create($data + ['is_demo' => false]);

        $copy = SiteContent::get('copy', SiteContent::defaults()['copy']);

        return back()->with('success', $copy['messages_service_request_success']);
    }

    private function serviceTypes(): array
    {
        $copy = SiteContent::get('copy', SiteContent::defaults()['copy']);

        return collect(range(1, 4))
            ->map(fn (int $number) => $copy["services_offer_{$number}_title"])
            ->all();
    }
}

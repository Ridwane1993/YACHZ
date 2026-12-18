<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ServiceRequestController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Services/Index', [
            'services' => config('yachz.service_types'),
            'cities' => array_keys(config('yachz.delivery_zones')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', Rule::in(array_keys(config('yachz.delivery_zones')))],
            'service_type' => ['required', Rule::in(config('yachz.service_types'))],
            'project_description' => ['required', 'string', 'min:20', 'max:3000'],
        ]);

        ServiceRequest::create($data + ['is_demo' => false]);

        return back()->with('success', 'Ta demande a bien été enregistrée. Les coordonnées de contact de l’équipe YACHZ restent à configurer.');
    }
}

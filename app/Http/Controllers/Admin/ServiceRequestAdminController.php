<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ServiceRequestAdminController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Requests/Index', [
            'requests' => ServiceRequest::query()->latest()->limit(100)->get(),
        ]);
    }

    public function update(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'contacted', 'quoted', 'closed'])],
        ]);

        $serviceRequest->update($data);

        return back()->with('success', 'Statut de la demande mis à jour.');
    }
}

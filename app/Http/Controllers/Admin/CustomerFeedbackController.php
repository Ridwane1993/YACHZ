<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CustomerFeedbackController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Feedback/Index', [
            'feedback' => CustomerFeedback::query()->with(['order:id,order_number', 'product:id,name'])->latest()->limit(200)->get(),
        ]);
    }

    public function update(Request $request, CustomerFeedback $customerFeedback): RedirectResponse
    {
        $allowed = $customerFeedback->type === 'review'
            ? ['new', 'approved', 'rejected']
            : ['new', 'in_progress', 'resolved', 'closed'];
        $data = $request->validate(['status' => ['required', Rule::in($allowed)]]);
        $customerFeedback->update($data);

        return back()->with('success', 'Statut du retour client mis à jour.');
    }
}

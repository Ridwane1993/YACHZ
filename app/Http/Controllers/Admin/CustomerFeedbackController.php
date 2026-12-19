<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CustomerFeedbackController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Feedback/Index', [
            'feedback' => CustomerFeedback::query()
                ->with(['order:id,order_number', 'product:id,name'])
                ->latest()
                ->limit(200)
                ->get()
                ->map(function (CustomerFeedback $item): array {
                    $feedback = $item->toArray();
                    $feedback['media'] = collect($item->media ?? [])->map(fn (array $attachment) => [
                        'url' => Storage::disk('public')->url($attachment['path']),
                        'type' => $attachment['type'],
                        'mime_type' => $attachment['mime_type'],
                    ])->values()->all();

                    return $feedback;
                }),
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

<?php

namespace App\Http\Controllers;

use App\Models\CustomerFeedback;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CustomerFeedbackController extends Controller
{
    public function index(Request $request): Response
    {
        $data = $request->validate(['product_id' => ['nullable', 'integer', 'exists:products,id']]);

        return Inertia::render('Feedback/Index', [
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'selectedProductId' => $data['product_id'] ?? null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $copy = SiteContent::get('copy', SiteContent::defaults()['copy']);
        $data = $request->validate([
            'type' => ['required', Rule::in(['review', 'support'])],
            'order_number' => ['required', 'string', 'max:40'],
            'phone' => ['required', 'string', 'max:30'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        $order = Order::query()
            ->where('order_number', strtoupper(trim($data['order_number'])))
            ->where('phone', trim($data['phone']))
            ->first();

        if (! $order) {
            return back()->withErrors(['order_number' => $copy['messages_feedback_order_not_found']])->withInput();
        }

        if ($data['type'] === 'review') {
            $validator = Validator::make($data, [
                'product_id' => ['required', 'integer', Rule::exists('order_items', 'product_id')->where('order_id', $order->id)],
                'rating' => ['required', 'integer', 'min:1', 'max:5'],
            ]);
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }
            if ($order->status !== 'delivered') {
                return back()->withErrors(['order_number' => $copy['messages_feedback_review_after_delivery']])->withInput();
            }
            if (CustomerFeedback::query()->where('order_id', $order->id)->where('product_id', $data['product_id'])->where('type', 'review')->exists()) {
                return back()->withErrors(['product_id' => $copy['messages_feedback_duplicate_review']])->withInput();
            }
        }

        CustomerFeedback::create([
            'order_id' => $order->id,
            'product_id' => $data['type'] === 'review' ? $data['product_id'] : null,
            'type' => $data['type'],
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'phone' => $order->phone,
            'rating' => $data['type'] === 'review' ? $data['rating'] : null,
            'message' => $data['message'],
            'status' => 'new',
        ]);

        return back()->with('success', $data['type'] === 'review'
            ? $copy['messages_feedback_review_success']
            : $copy['messages_feedback_support_success']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CustomerFeedback;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class CustomerFeedbackController extends Controller
{
    public function index(Request $request): Response
    {
        $data = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'token' => ['nullable', 'uuid'],
        ]);
        $products = Product::query()->where('is_active', true);

        if (isset($data['product_id'])) {
            $products->orWhere('id', $data['product_id']);
        }

        $prefilledOrder = null;
        if (isset($data['product_id'], $data['token'])) {
            $prefilledOrder = Order::query()
                ->where('public_token', $data['token'])
                ->where('status', 'delivered')
                ->whereHas('items', fn ($query) => $query->where('product_id', $data['product_id']))
                ->first(['id', 'order_number', 'phone']);
        }

        return Inertia::render('Feedback/Index', [
            'products' => $products->orderBy('name')->get(['id', 'name']),
            'selectedProductId' => isset($data['product_id']) ? (int) $data['product_id'] : null,
            'prefilledOrder' => $prefilledOrder ? [
                'order_number' => $prefilledOrder->order_number,
                'phone' => $prefilledOrder->phone,
            ] : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $copy = SiteContent::get('copy', SiteContent::defaults()['copy']);
        $rules = [
            'type' => ['required', Rule::in(['review', 'support'])],
            'order_number' => ['required', 'string', 'max:40'],
            'phone' => ['required', 'string', 'max:30'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
        if ($request->input('type') === 'review') {
            $rules['media'] = ['nullable', 'array', 'max:3'];
            $rules['media.*'] = ['file', 'mimes:jpg,jpeg,png,webp,mp4,webm,mov', 'max:10240'];
        }
        $data = $request->validate($rules);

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

        $media = [];
        $mediaFiles = $data['type'] === 'review' ? $request->file('media', []) : [];
        foreach ($mediaFiles as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store('customer-feedback', 'public');
            if (! is_string($path) || $path === '') {
                throw new RuntimeException('Impossible d’enregistrer un média de l’avis.');
            }

            $mimeType = $file->getMimeType() ?: 'application/octet-stream';
            $media[] = [
                'path' => $path,
                'type' => str_starts_with($mimeType, 'video/') ? 'video' : 'image',
                'mime_type' => $mimeType,
            ];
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
            'media' => $media ?: null,
            'status' => 'new',
        ]);

        return back()->with('success', $data['type'] === 'review'
            ? $copy['messages_feedback_review_success']
            : $copy['messages_feedback_support_success']);
    }
}

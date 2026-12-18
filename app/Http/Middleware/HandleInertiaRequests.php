<?php

namespace App\Http\Middleware;

use App\Models\SiteContent;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version($request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'siteSettings' => SiteContent::publicSettings(),
            'cartCount' => array_sum($request->session()->get('cart', [])),
            'auth' => [
                'user' => $request->user() ? [
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'is_admin' => $request->user()->is_admin,
                    'is_super_admin' => $request->user()->is_super_admin,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'notice' => fn () => $request->session()->get('notice'),
            ],
        ];
    }
}

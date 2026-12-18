<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Setup;
use Illuminate\Support\Collection;

class SetupDiscount
{
    public function forCart(array $cart, array|int|null $setupIds, ?Collection $lockedProducts = null): array
    {
        $setupIds = is_array($setupIds) ? array_unique($setupIds) : ($setupIds ? [$setupIds] : []);
        $totalDiscount = 0;
        $setupNames = [];
        $remainingCart = array_map('intval', $cart);

        foreach ($setupIds as $setupId) {
            $setup = Setup::query()->with('products')->where('is_active', true)->find($setupId);

            if (! $setup || $setup->products->isEmpty()) {
                continue;
            }

            $eligibleTotal = 0;
            $bundleCount = null;
            $eligible = true;

            foreach ($setup->products as $setupProduct) {
                $quantity = (int) $setupProduct->pivot->quantity;
                $cartQuantity = (int) ($remainingCart[$setupProduct->id] ?? 0);
                $availableBundles = intdiv($cartQuantity, $quantity);
                $bundleCount = $bundleCount === null ? $availableBundles : min($bundleCount, $availableBundles);

                if ($availableBundles < 1) {
                    $eligible = false;
                    break;
                }

                /** @var Product|null $product */
                $product = $lockedProducts?->get($setupProduct->id) ?? $setupProduct;

                if (! $product || ! $product->is_active) {
                    $eligible = false;
                    break;
                }

                $eligibleTotal += (int) $product->price * $quantity;
            }

            if (! $eligible) {
                continue;
            }

            $eligibleTotal *= $bundleCount ?? 0;
            $totalDiscount += intdiv($eligibleTotal * $setup->discount_percent, 100);
            $setupNames[] = $setup->name;

            foreach ($setup->products as $setupProduct) {
                $remainingCart[$setupProduct->id] -= (int) $setupProduct->pivot->quantity * ($bundleCount ?? 0);
            }
        }

        return [
            'amount' => $totalDiscount,
            'name' => $setupNames ? implode(', ', array_unique($setupNames)) : null,
        ];
    }
}

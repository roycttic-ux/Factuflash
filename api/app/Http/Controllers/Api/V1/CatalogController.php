<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function show($identifier): JsonResponse
    {
        if (is_numeric($identifier)) {
            $user = User::with('settings')->find((int)$identifier);
        } else {
            $settings = UserSetting::where('slug', $identifier)->with('user.settings')->first();
            $user = $settings ? $settings->user : null;
        }

        if (!$user || !$user->settings) {
            return response()->json(['error' => 'Vendedor no encontrado'], 404);
        }

        // El comercio puede apagar su catálogo: se responde igual que si no existiera.
        if ($user->settings->catalog_enabled === false) {
            return response()->json(['error' => 'Catálogo no disponible'], 404);
        }

        $showStock = (bool) $user->settings->catalog_show_stock;
        $showPrice = (bool) $user->settings->catalog_show_price;
        $products = Product::where('user_id', $user->id)
            ->where(function($q) {
                $q->where('stock', '>', 0)
                  ->orWhere('unlimited_stock', true);
            })
            ->orderBy('name', 'asc')
            ->get()
            ->map(function (Product $product) use ($showStock, $showPrice) {
                $public = $product->only(['id', 'name', 'description', 'category', 'tags', 'image_url', 'images']);
                $public['variants'] = collect($product->variants ?? [])->map(function ($variant) use ($showStock) {
                    return \Illuminate\Support\Arr::only((array) $variant, $showStock
                        ? ['id', 'name', 'value', 'image_url', 'stock']
                        : ['id', 'name', 'value', 'image_url']);
                })->values()->all();
                if ($showPrice) $public['cost_usd'] = $product->cost_usd;
                if ($showStock) {
                    $public['stock'] = $product->stock;
                    $public['unlimited_stock'] = $product->unlimited_stock;
                }
                return $public;
            });

        return response()->json([
            'company' => [
                'name' => $user->settings->company_name ?? $user->name,
                'logo' => $user->settings->company_logo,
                'whatsapp' => $user->settings->whatsapp_number,
                'show_whatsapp' => (bool) $user->settings->show_whatsapp_button,
                'settings' => [
                    'catalog_theme' => $user->settings->catalog_theme ?? 'white',
                    'catalog_title' => $user->settings->catalog_title,
                    'catalog_description' => $user->settings->catalog_description,
                    'catalog_instagram' => $user->settings->catalog_instagram,
                    'catalog_facebook' => $user->settings->catalog_facebook,
                    'catalog_tiktok' => $user->settings->catalog_tiktok,
                    'catalog_show_stock' => (bool) $user->settings->catalog_show_stock,
                    'catalog_show_price' => (bool) $user->settings->catalog_show_price,
                    'dollar_rate' => $user->settings->dollar_rate ?? 1000,
                    'whatsapp_number' => $user->settings->whatsapp_number,
                    'show_whatsapp_button' => (bool) $user->settings->show_whatsapp_button,
                    'catalog_grid_columns' => (int) ($user->settings->catalog_grid_columns ?? 1),
                    'catalog_video_url' => $user->settings->catalog_video_url,
                ]
            ],
            'products' => $products
        ]);
    }
}

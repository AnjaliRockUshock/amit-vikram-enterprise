<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\PortfolioItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function business(): JsonResponse
    {
        $business = config('business');
        $business['seo_title'] = config('seo.title');
        $business['seo_description'] = config('seo.description');
        $business['seo_keywords'] = config('seo.keywords');
        $business['whatsapp_url'] = 'https://wa.me/'.$business['whatsapp'].'?text='.rawurlencode($business['whatsapp_text']);
        $business['tel_url'] = 'tel:+'.$business['phone_e164'];
        $business['tel_alt_url'] = 'tel:+'.$business['phone_alt_e164'];
        $business['mail_url'] = filled($business['email'] ?? null) ? 'mailto:'.$business['email'] : null;

        return response()->json($business);
    }

    public function products(Request $request): JsonResponse
    {
        $products = Product::query()
            ->when(
                $request->filled('category') && $request->string('category')->toString() !== 'All',
                fn ($query) => $query->where('category', $request->string('category')->toString())
            )
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json($products);
    }

    public function gallery(): JsonResponse
    {
        $items = GalleryItem::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($items);
    }

    public function portfolio(): JsonResponse
    {
        $items = PortfolioItem::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($items);
    }
}

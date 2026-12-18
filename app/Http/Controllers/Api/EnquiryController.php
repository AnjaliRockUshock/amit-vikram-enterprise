<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'product' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
            'website' => ['nullable', 'string', 'max:200'],
        ]);

        $received = 'Enquiry received. We will call you back during shop hours.';

        if (filled($data['website'] ?? null)) {
            return response()->json(['message' => $received], 201);
        }

        unset($data['website']);
        $data['product'] = $data['product'] ?? null;

        $enquiry = Enquiry::create($data);

        return response()->json([
            'message' => $received,
            'id' => $enquiry->id,
        ], 201);
    }
}

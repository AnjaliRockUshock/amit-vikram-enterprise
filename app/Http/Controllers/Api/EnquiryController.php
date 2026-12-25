<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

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

        try {
            Mail::to(config('business.email'))->send(new EnquiryReceived($enquiry));
        } catch (Throwable $exception) {
            Log::error('Enquiry email could not be sent.', [
                'enquiry_id' => $enquiry->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return response()->json([
            'message' => $received,
            'id' => $enquiry->id,
        ], 201);
    }
}

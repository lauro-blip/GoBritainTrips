<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnquiryRequest;
use App\Services\EnquiryService;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(EnquiryRequest $request, EnquiryService $service)
    {
        // Honeypot: bots fill the hidden "website" field. Pretend success, store nothing.
        if ($request->filled('website')) {
            return $this->success($request, null);
        }

        $enquiry = $service->create($request, $request->validated());

        return $this->success($request, $enquiry);
    }

    private function success(Request $request, $enquiry)
    {
        $event = $enquiry ? [
            'form_name' => $enquiry->form_name,
            'package_name' => $enquiry->package_name,
        ] : null;

        // Flashed so the Thank You page fires the conversion event exactly once (not on refresh).
        $request->session()->flash('lead_event', $event);

        $url = route('thank-you');

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'redirect' => $url, 'event' => $event])
            : redirect($url);
    }
}

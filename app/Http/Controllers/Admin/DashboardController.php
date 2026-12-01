<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'thisWeek' => Enquiry::where('created_at', '>=', now()->startOfWeek())->count(),
            'new' => Enquiry::where('status', 'new')->count(),
            'unactioned' => Enquiry::where('status', 'new')->where('created_at', '<', now()->subDay())->count(),
            'ghlFailed' => Enquiry::where('ghl_status', 'failed')->count(),
            'recent' => Enquiry::latest()->take(8)->get(),
            'total' => Enquiry::count(),
            // Pipeline: count per status, in the fixed status order (zeros included)
            'statuses' => collect(Enquiry::STATUSES)->mapWithKeys(fn ($s) => [$s => 0])
                ->merge(Enquiry::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'))->only(Enquiry::STATUSES),
        ]);
    }
}

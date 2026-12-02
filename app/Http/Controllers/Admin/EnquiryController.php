<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SyncEnquiryToGhl;
use App\Jobs\SyncEnquiryToSheet;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends Controller
{
    private function filtered(Request $request)
    {
        return Enquiry::query()
            ->when($request->query('q'), function ($q, $s) {
                $q->where(fn ($w) => $w->where('first_name', 'like', "%$s%")->orWhere('last_name', 'like', "%$s%")
                    ->orWhere('email', 'like', "%$s%")->orWhere('phone_e164', 'like', "%$s%")->orWhere('package_name', 'like', "%$s%"));
            })
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('form'), fn ($q, $s) => $q->where('form_name', $s))
            ->when($request->query('source'), fn ($q, $s) => $q->where('tracking_last->utm_source', $s))
            ->when($request->query('from'), fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->query('to'), fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest();
    }

    public function index(Request $request)
    {
        return view('admin.enquiries.index', [
            'enquiries' => $this->filtered($request)->paginate(25)->withQueryString(),
            'forms' => Enquiry::distinct()->pluck('form_name'),
        ]);
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', ['enquiry' => $enquiry->load('notes.author', 'package')]);
    }

    public function status(Request $request, Enquiry $enquiry)
    {
        $enquiry->update($request->validate(['status' => ['required', 'in:'.implode(',', Enquiry::STATUSES)]]));

        return back()->with('status', 'Status updated.');
    }

    public function note(Request $request, Enquiry $enquiry)
    {
        $enquiry->notes()->create([
            'body' => strip_tags($request->validate(['body' => ['required', 'max:3000']])['body']),
            'admin_user_id' => $request->user('admin')->id,
        ]);

        return back()->with('status', 'Note added.');
    }

    public function retryGhl(Enquiry $enquiry)
    {
        if (! SyncEnquiryToGhl::isEnabled()) {
            return back()->with('error', 'GoHighLevel is off: GHL_API_TOKEN and GHL_LOCATION_ID are not set in .env.');
        }
        $enquiry->update(['ghl_status' => 'pending', 'ghl_error' => null]);
        SyncEnquiryToGhl::dispatch($enquiry->id);

        return back()->with('status', 'GHL sync queued. Refresh in a moment to see the result.');
    }

    public function retrySheet(Enquiry $enquiry)
    {
        if (! SyncEnquiryToSheet::enabled()) {
            return back()->with('error', 'The Google Sheet log is off: save the web app URL and secret in Admin > Google Sheet first.');
        }
        $enquiry->update(['sheet_status' => 'pending', 'sheet_error' => null]);
        SyncEnquiryToSheet::dispatch($enquiry->id);

        return back()->with('status', 'Google Sheet sync queued. Refresh in a moment to see the result.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Date', 'Status', 'Form', 'Package', 'First name', 'Last name', 'Email', 'Phone', 'Travel date', 'Second quote', 'Time of year', 'Group', 'Nights', 'Message', 'Quiz answers',
                'Source', 'Medium', 'Campaign', 'Term', 'Content', 'GCLID', 'Referrer', 'Landing page', 'Consent', 'Consent time', 'Terms version', 'IP', 'GHL status']);
            $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;   // CSV formula injection guard
            $query->chunk(200, function ($rows) use ($out, $safe) {
                foreach ($rows as $e) {
                    $t = $e->tracking_last ?? [];
                    fputcsv($out, array_map($safe, [
                        $e->id, $e->created_at, $e->status, $e->form_name, $e->package_name, $e->first_name, $e->last_name, $e->email, $e->phone_e164,
                        $e->travel_date, $e->second_quote, $e->time_of_year, $e->group_size, $e->nights, $e->message,
                        collect($e->quiz_answers ?? [])->map(fn ($a, $k) => "$k: {$a['label']}")->implode('; '),
                        $t['utm_source'] ?? '', $t['utm_medium'] ?? '', $t['utm_campaign'] ?? '', $t['utm_term'] ?? '', $t['utm_content'] ?? '', $t['gclid'] ?? '',
                        $t['referrer'] ?? '', $t['landing_page'] ?? '',
                        $e->consent_given ? 'yes' : 'no', $e->consented_at, $e->terms_version, $e->ip_address, $e->ghl_status,
                    ]));
                }
            });
            fclose($out);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}

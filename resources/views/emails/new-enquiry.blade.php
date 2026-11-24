<!doctype html>
<html><body style="font-family:Arial,sans-serif;font-size:15px;color:#1B2C44">
<h2>New enquiry from {{ $enquiry->fullName() }}</h2>
<p><strong>Form:</strong> {{ $enquiry->form_name }}@if($enquiry->package_name) &middot; <strong>Package:</strong> {{ $enquiry->package_name }}@endif</p>
<table cellpadding="4" style="border-collapse:collapse">
    <tr><td><strong>Email</strong></td><td>{{ $enquiry->email }}</td></tr>
    <tr><td><strong>Phone</strong></td><td>{{ $enquiry->phone_e164 }}</td></tr>
    <tr><td><strong>Travel date</strong></td><td>{{ $enquiry->travel_date ?: '-' }}</td></tr>
    <tr><td><strong>Second quote</strong></td><td>{{ $enquiry->second_quote ?: '-' }}</td></tr>
    <tr><td><strong>Time of year / group / nights</strong></td><td>{{ $enquiry->time_of_year ?: '-' }} / {{ $enquiry->group_size ?: '-' }} / {{ $enquiry->nights ?: '-' }}</td></tr>
    <tr><td valign="top"><strong>Message</strong></td><td>{!! nl2br(e($enquiry->message ?: '-')) !!}</td></tr>
</table>
@if($enquiry->quiz_answers)
    <h3>Quiz answers</h3>
    <ul>@foreach($enquiry->quiz_answers as $key => $a)<li>{{ $key }}: {{ $a['label'] }}</li>@endforeach</ul>
@endif
<p><a href="{{ route('admin.enquiries.show', $enquiry) }}">Open in admin</a></p>
</body></html>

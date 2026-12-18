<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $type = $request->input('type') === 'contact' ? 'contact' : 'enquiry';

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\s\-]{8,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'batch' => ['nullable', 'string', 'max:150'],
            'stream' => [$type === 'enquiry' || $request->has('stream') ? 'required' : 'nullable', 'string', 'max:150'],
            'course' => [$type === 'enquiry' ? 'required' : 'nullable', 'string', 'max:190'],
            'message' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'max:0'], // honeypot: must stay empty
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'website.max' => 'Spam detected.',
        ]);

        unset($data['website']);

        $enquiry = Enquiry::create($data + [
            'type' => $type,
            'status' => 'new',
            'ip_address' => $request->ip(),
            'source_url' => substr((string) $request->headers->get('referer'), 0, 250),
        ]);

        $this->notify($enquiry);

        $message = setting('enquiry_success_message', 'Your enquiry has been received successfully. Our counselor will contact you shortly.');

        $popup = [
            'name' => \Illuminate\Support\Str::of($enquiry->name)->trim()->explode(' ')->first(),
            'reference' => $enquiry->reference,
            'phone' => $enquiry->phone,
        ];

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message] + $popup);
        }

        return back()->with('success', $message)->with('enquiry_popup', $popup);
    }

    /** Plain-text summary used in the notification email. */
    protected function summaryText(Enquiry $e): string
    {
        if ($e->type === 'contact') {
            return "*New Admission / Contact Enquiry*\n\n"
                ."*Name:* {$e->name}\n"
                ."*Phone:* {$e->phone}\n"
                ."*Interested Stream:* ".($e->stream ?: '-')."\n"
                ."*Query:* ".($e->message ?: 'Requesting course syllabus & fee details');
        }

        return "*NEW ADMISSION & COURSE ENQUIRY*\n"
            ."--------------------------------\n"
            ."*Student Name:* {$e->name}\n"
            ."*Mobile Number:* {$e->phone}\n"
            ."*Qualification:* ".($e->qualification ?: '-')."\n"
            ."*Selected Domain:* ".($e->stream ?: '-')."\n"
            ."*Specific Course:* ".($e->course ?: '-')."\n"
            ."*Preferred Batch:* ".($e->batch ?: '-')."\n"
            ."*Student Query:* ".($e->message ?: 'Need fee structure, syllabus & batch start dates.')."\n"
            ."--------------------------------\n"
            .'_Sent from '.setting('site_name', 'CADD CITY').' Website Portal_';
    }

    protected function notify(Enquiry $e): void
    {
        $to = setting('enquiry_notify_email');
        if (! $to) {
            return;
        }

        try {
            Mail::raw($this->summaryText($e)."\n\nView: ".route('admin.enquiries.show', $e), function ($m) use ($to, $e) {
                $m->to($to)->subject('New '.ucfirst($e->type).' - '.$e->name);
            });
        } catch (\Throwable $ex) {
            Log::warning('Enquiry mail failed: '.$ex->getMessage());
        }
    }
}

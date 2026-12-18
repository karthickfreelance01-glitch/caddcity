<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    protected function filtered(Request $request)
    {
        return Enquiry::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->to))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->q.'%';
                $id = (int) preg_replace('/\D/', '', (string) $request->q);
                $q->where(fn ($w) => $w->where('name', 'like', $term)->when($id, fn ($x) => $x->orWhere('id', $id))->orWhere('phone', 'like', $term)
                    ->orWhere('course', 'like', $term)->orWhere('stream', 'like', $term));
            })
            ->latest();
    }

    public function index(Request $request)
    {
        return view('admin.enquiries.index', [
            'enquiries' => $this->filtered($request)->paginate(25)->withQueryString(),
        ]);
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))],
            'admin_note' => ['nullable', 'string', 'max:3000'],
        ]);
        $enquiry->update($data);

        return back()->with('success', 'Enquiry updated.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted.');
    }

    public function export(Request $request)
    {
        $rows = $this->filtered($request)->get();
        $filename = 'enquiries-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Tamil/₹ correctly
            fputcsv($out, ['Reference', 'Date', 'Type', 'Name', 'Phone', 'Email', 'Qualification', 'Stream', 'Course', 'Batch', 'Message', 'Status', 'Note']);
            foreach ($rows as $e) {
                fputcsv($out, [
                    $e->reference, $e->created_at->format('d-m-Y H:i'), $e->type, $e->name, $e->phone, $e->email,
                    $e->qualification, $e->stream, $e->course, $e->batch, $e->message,
                    Enquiry::STATUSES[$e->status] ?? $e->status, $e->admin_note,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

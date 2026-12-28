<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\Policy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CustomerDocumentController extends Controller
{
    public function store(Request $request, Customer $customer)
    {
        $this->ensureCustomerAccess($request, $customer);

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'category' => ['required', Rule::in(['kyc', 'policy', 'premium_receipt', 'proposal', 'renewal', 'claim', 'other'])],
            'policy_id' => ['nullable', 'integer', Rule::exists('policies', 'id')->where('agency_id', $request->user()->agency_id)->where('customer_id', $customer->id)],
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx|max:10240',
        ]);

        $file = $request->file('document');
        $path = $file->store('customer-documents/' . $request->user()->agency_id . '/' . $customer->id, 'local');

        $customer->documents()->create([
            'agency_id' => $request->user()->agency_id,
            'policy_id' => $data['policy_id'] ?? null,
            'uploaded_by' => $request->user()->id,
            'category' => $data['category'],
            'title' => $data['title'],
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return back()->with('success', 'Document uploaded securely.');
    }

    public function download(Request $request, Customer $customer, CustomerDocument $document)
    {
        $this->ensureCustomerAccess($request, $customer);
        abort_unless($document->customer_id === $customer->id && $document->agency_id === $request->user()->agency_id, 404);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(Request $request, Customer $customer, CustomerDocument $document)
    {
        $this->ensureCustomerAccess($request, $customer);
        abort_unless($document->customer_id === $customer->id && $document->agency_id === $request->user()->agency_id, 404);

        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }

    private function ensureCustomerAccess(Request $request, Customer $customer): void
    {
        abort_unless($customer->agency_id === $request->user()->agency_id, 404);
    }
}

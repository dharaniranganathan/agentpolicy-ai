<?php

namespace App\\Http\\Controllers;

use App\\Models\\Customer;
use App\\Models\\CustomerDocument;
use App\\Services\\EncryptedPrivateFile;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Storage;
use Illuminate\\Validation\\Rule;

class CustomerDocumentController extends Controller
{
    public function store(Request $request, Customer $customer, EncryptedPrivateFile $files)
    {
        $this->ensureCustomerAccess($request, $customer);

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'category' => ['required', Rule::in(['kyc', 'policy', 'premium_receipt', 'proposal', 'renewal', 'claim', 'other'])],
            'policy_id' => ['nullable', 'integer', Rule::exists('policies', 'id')->where('agency_id', $request->user()->agency_id)->where('customer_id', $customer->id)],
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx|max:10240',
        ]);

        $file = $request->file('document');
        $path = $files->store($file, 'customer-documents/' . $request->user()->agency_id . '/' . $customer->id);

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

    public function download(Request $request, Customer $customer, CustomerDocument $document, EncryptedPrivateFile $files)
    {
        $this->ensureCustomerAccess($request, $customer);
        abort_unless($document->customer_id === $customer->id && $document->agency_id === $request->user()->agency_id, 404);
        abort_unless($files->exists($document->file_path), 404);

        $payload = $files->read($document->file_path);

        return response()->streamDownload(
            static function () use ($payload): void {
                echo $payload['contents'];
            },
            $document->original_name,
            [
                'Content-Type' => $document->mime_type ?: $payload['mime_type'],
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }

    public function destroy(Request $request, Customer $customer, CustomerDocument $document, EncryptedPrivateFile $files)
    {
        $this->ensureCustomerAccess($request, $customer);
        abort_unless($document->customer_id === $customer->id && $document->agency_id === $request->user()->agency_id, 404);

        $files->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }

    private function ensureCustomerAccess(Request $request, Customer $customer): void
    {
        abort_unless($customer->agency_id === $request->user()->agency_id, 404);
    }
}

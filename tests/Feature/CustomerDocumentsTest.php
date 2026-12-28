<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\User;
use App\Services\EncryptedPrivateFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerDocumentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_upload_and_download_an_encrypted_private_customer_policy_document(): void
    {
        Storage::fake('local');
        [$agency, $user] = $this->makeAgencyUser();
        $customer = Customer::create(['agency_id' => $agency->id, 'name' => 'Test Customer']);
        $plainContents = 'POLICY-SAMPLE-CONTENT-2026';
        $upload = UploadedFile::fake()->createWithContent('schedule.pdf', $plainContents);

        $response = $this->actingAs($user)->post(route('customers.documents.store', $customer), [
            'title' => 'Policy schedule',
            'category' => 'policy',
            'document' => $upload,
        ]);

        $response->assertRedirect();
        $document = CustomerDocument::firstOrFail();
        Storage::disk('local')->assertExists($document->file_path);
        $ciphertext = Storage::disk('local')->get($document->file_path);
        $this->assertStringNotContainsString($plainContents, $ciphertext);

        $decrypted = app(EncryptedPrivateFile::class)->read($document->file_path)['contents'];
        $this->assertSame($plainContents, $decrypted);

        $download = $this->actingAs($user)
            ->get(route('customers.documents.download', [$customer, $document]));
        $download->assertOk();
        $this->assertSame($plainContents, $download->streamedContent());
    }

    public function test_agent_cannot_download_another_agencys_customer_document(): void
    {
        Storage::fake('local');
        [$agencyA, $userA] = $this->makeAgencyUser('A');
        [$agencyB] = $this->makeAgencyUser('B');
        $customer = Customer::create(['agency_id' => $agencyB->id, 'name' => 'Private Customer']);
        $path = 'customer-documents/private/policy.pdf.enc';
        Storage::disk('local')->put($path, 'private');
        $document = CustomerDocument::create([
            'agency_id' => $agencyB->id,
            'customer_id' => $customer->id,
            'uploaded_by' => $userA->id,
            'category' => 'policy',
            'title' => 'Private policy',
            'file_path' => $path,
            'original_name' => 'policy.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 7,
        ]);

        $this->actingAs($userA)
            ->get(route('customers.documents.download', [$customer, $document]))
            ->assertNotFound();
    }

    public function test_customer_profile_photo_is_encrypted_and_decrypted_only_for_authorized_avatar_request(): void
    {
        Storage::fake('local');
        [$agency, $user] = $this->makeAgencyUser();
        $customer = Customer::create(['agency_id' => $agency->id, 'name' => 'Photo Customer']);

        $this->actingAs($user)->put(route('customers.update', $customer), [
            'name' => 'Photo Customer',
            'profile_image' => UploadedFile::fake()->image('profile.png'),
        ])->assertRedirect(route('customers.show', $customer));

        $customer->refresh();
        $this->assertNotNull($customer->profile_image_path);
        $ciphertext = Storage::disk('local')->get($customer->profile_image_path);
        $this->assertStringNotContainsString('PNG', $ciphertext);

        $this->actingAs($user)
            ->get(route('customers.avatar', $customer))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    private function makeAgencyUser(string $suffix = ''): array
    {
        $agency = Agency::create(['name' => 'Agency ' . $suffix]);
        $user = User::create([
            'agency_id' => $agency->id,
            'name' => 'Agent ' . $suffix,
            'email' => 'agent' . $suffix . '@example.test',
            'password' => 'password-password',
            'role' => 'owner',
        ]);

        return [$agency, $user];
    }
}

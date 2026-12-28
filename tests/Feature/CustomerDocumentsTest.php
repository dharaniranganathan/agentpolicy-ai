<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerDocumentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_upload_and_download_a_private_customer_policy_document(): void
    {
        Storage::fake('local');
        [$agency, $user] = $this->makeAgencyUser();
        $customer = Customer::create(['agency_id' => $agency->id, 'name' => 'Test Customer']);

        $response = $this->actingAs($user)->post(route('customers.documents.store', $customer), [
            'title' => 'Policy schedule',
            'category' => 'policy',
            'document' => UploadedFile::fake()->create('schedule.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect();
        $document = CustomerDocument::firstOrFail();
        Storage::disk('local')->assertExists($document->file_path);

        $this->actingAs($user)
            ->get(route('customers.documents.download', [$customer, $document]))
            ->assertOk();
    }

    public function test_agent_cannot_download_another_agencys_customer_document(): void
    {
        Storage::fake('local');
        [$agencyA, $userA] = $this->makeAgencyUser('A');
        [$agencyB] = $this->makeAgencyUser('B');
        $customer = Customer::create(['agency_id' => $agencyB->id, 'name' => 'Private Customer']);
        $path = 'customer-documents/private/policy.pdf';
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

    public function test_customer_profile_photo_is_stored_privately(): void
    {
        Storage::fake('local');
        [$agency, $user] = $this->makeAgencyUser();
        $customer = Customer::create(['agency_id' => $agency->id, 'name' => 'Photo Customer']);

        $this->actingAs($user)->put(route('customers.update', $customer), [
            'name' => 'Photo Customer',
            'profile_image' => UploadedFile::fake()->create('profile.png', 100, 'image/png'),
        ])->assertRedirect(route('customers.show', $customer));

        $customer->refresh();
        $this->assertNotNull($customer->profile_image_path);
        Storage::disk('local')->assertExists($customer->profile_image_path);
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

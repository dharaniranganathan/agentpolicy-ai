<?php

namespace Tests\\Feature;

use App\\Models\\Agency;
use App\\Models\\Customer;
use App\\Models\\CustomerDocument;
use App\\Models\\User;
use App\\Services\\EncryptedPrivateFile;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Illuminate\\Http\\UploadedFile;
use Illuminate\\Support\\Facades\\Http;
use Illuminate\\Support\\Facades\\Storage;
use Tests\\TestCase;

class AgentAssignmentAndDocumentReaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_sees_only_customers_assigned_to_them(): void
    {
        $agency = Agency::create(['name' => 'Assignment Agency']);
        $agentOne = $this->makeUser($agency, 'one', 'agent');
        $agentTwo = $this->makeUser($agency, 'two', 'agent');

        $mine = Customer::create(['agency_id' => $agency->id, 'assigned_agent_id' => $agentOne->id, 'name' => 'My Customer']);
        $other = Customer::create(['agency_id' => $agency->id, 'assigned_agent_id' => $agentTwo->id, 'name' => 'Other Agent Customer']);

        $this->actingAs($agentOne)->get(route('customers.index'))
            ->assertOk()->assertSee('My Customer')->assertDontSee('Other Agent Customer');

        $this->actingAs($agentOne)->get(route('customers.show', $other))->assertNotFound();
        $this->actingAs($agentOne)->get(route('customers.show', $mine))->assertOk();
    }

    public function test_ai_document_reader_requires_consent_and_returns_extracted_fields_after_consent(): void
    {
        Storage::fake('local');
        config([
            'agentpolicy.ai_enabled' => true,
            'agentpolicy.ai_api_key' => 'test-key',
            'agentpolicy.document_ai_model' => 'test-vision-model',
        ]);

        $agency = Agency::create(['name' => 'Reader Agency']);
        $owner = $this->makeUser($agency, 'owner', 'owner');
        $customer = Customer::create(['agency_id' => $agency->id, 'name' => 'Sample Customer']);
        $file = UploadedFile::fake()->image('policy.png');
        $path = app(EncryptedPrivateFile::class)->store($file, 'customer-documents/' . $agency->id . '/' . $customer->id);
        $document = CustomerDocument::create([
            'agency_id' => $agency->id,
            'customer_id' => $customer->id,
            'uploaded_by' => $owner->id,
            'category' => 'policy',
            'title' => 'Policy image',
            'file_path' => $path,
            'original_name' => 'policy.png',
            'mime_type' => 'image/png',
            'file_size' => 120,
        ]);

        Http::fake(['*' => Http::response([
            'choices' => [['message' => ['content' => json_encode([
                'policy_number' => 'POL-123',
                'premium_amount' => 12000,
                'confidence' => 'medium',
                'warnings' => [],
            ])]]],
        ], 200)]);

        $this->actingAs($owner)->post(route('customers.documents.extract', [$customer, $document]))
            ->assertSessionHasErrors('ai_consent');

        $this->actingAs($owner)->post(route('customers.documents.extract', [$customer, $document]), ['ai_consent' => '1'])
            ->assertRedirect()
            ->assertSessionHas('policy_extraction.policy_number', 'POL-123');

        Http::assertSent(fn ($request) => str_contains($request->url(), '/chat/completions')
            && data_get($request->data(), 'model') === 'test-vision-model');
    }

    private function makeUser(Agency $agency, string $suffix, string $role): User
    {
        return User::create([
            'agency_id' => $agency->id,
            'name' => ucfirst($suffix),
            'email' => $suffix . '@agentpolicy.test',
            'password' => 'password-password',
            'role' => $role,
            'locale' => 'en',
            'is_active' => true,
        ]);
    }
}

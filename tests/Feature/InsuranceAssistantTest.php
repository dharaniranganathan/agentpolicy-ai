<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InsuranceAssistantTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_ask_the_ai_assistant_and_only_aggregate_context_is_sent(): void
    {
        config([
            'agentpolicy.ai_enabled' => true,
            'agentpolicy.ai_api_key' => 'test-secret',
            'agentpolicy.ai_base_url' => 'https://ai.example.test/v1',
            'agentpolicy.ai_model' => 'test-model',
        ]);

        Http::fake([
            'ai.example.test/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => 'You have no active policies recorded yet.']]],
            ], 200),
        ]);

        $agency = Agency::create(['name' => 'Test Agency']);
        $user = User::create([
            'agency_id' => $agency->id,
            'name' => 'Test Agent',
            'email' => 'agent@example.test',
            'password' => 'password-password',
            'role' => 'owner',
            'locale' => 'en',
        ]);
        Customer::create([
            'agency_id' => $agency->id,
            'name' => 'Private Customer Name',
            'phone' => '9999999999',
            'email' => 'private@example.test',
        ]);

        $response = $this->actingAs($user)->post(route('assistant.ask'), [
            'question' => 'What should I focus on this week?',
            'ai_consent' => '1',
        ]);

        $response->assertRedirect(route('assistant.index'));
        $response->assertSessionHas('assistant_answer', 'You have no active policies recorded yet.');

        Http::assertSent(function ($request) {
            $body = $request->data();
            $messages = $body['messages'] ?? [];
            $prompt = json_encode($messages);

            return str_contains($prompt, 'What should I focus on this week?')
                && str_contains($prompt, 'active_policies')
                && !str_contains($prompt, 'Private Customer Name')
                && !str_contains($prompt, '9999999999')
                && !str_contains($prompt, 'private@example.test');
        });
    }

    public function test_assistant_is_disabled_without_ai_configuration(): void
    {
        config(['agentpolicy.ai_enabled' => false, 'agentpolicy.ai_api_key' => null]);

        $agency = Agency::create(['name' => 'Test Agency']);
        $user = User::create([
            'agency_id' => $agency->id,
            'name' => 'Test Agent',
            'email' => 'agent@example.test',
            'password' => 'password-password',
            'role' => 'owner',
            'locale' => 'en',
        ]);

        $response = $this->actingAs($user)->post(route('assistant.ask'), [
            'question' => 'How many renewals are coming?',
            'ai_consent' => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('assistant');
        Http::assertNothingSent();
    }

    public function test_assistant_requires_login(): void
    {
        $this->get(route('assistant.index'))->assertRedirect(route('login'));
    }
}

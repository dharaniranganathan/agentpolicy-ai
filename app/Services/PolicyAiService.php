<?php

namespace App\\Services;

use App\\Models\\Policy;
use Illuminate\\Support\\Facades\\Http;
use RuntimeException;

class PolicyAiService
{
    public function summarize(Policy $policy): string
    {
        $key = config('agentpolicy.ai_api_key');
        if (!config('agentpolicy.ai_enabled') || !$key) {
            throw new RuntimeException('AI assistant is not configured. An administrator must enable it and add an API key.');
        }

        // Deliberately exclude customer name, contact information, policy number and free-text notes.
        $facts = [
            'insurance_category' => $policy->product?->category,
            'product_name' => $policy->product?->name,
            'insurer_name' => $policy->insurer?->name,
            'premium_amount' => (string) $policy->premium_amount,
            'payment_frequency' => $policy->frequency,
            'renewal_date' => $policy->renewal_date?->toDateString(),
            'policy_status' => $policy->status,
        ];

        $response = Http::withToken($key)->timeout(25)->post(rtrim(config('agentpolicy.ai_base_url'), '/') . '/chat/completions', [
            'model' => config('agentpolicy.ai_model'),
            'messages' => [
                ['role'=>'system','content'=>'Explain the provided insurance record in plain language. Do not infer coverage, exclusions, benefits, claim eligibility, or give financial advice. Clearly say that the policy document and insurer must be checked for authoritative terms.'],
                ['role'=>'user','content'=>'Summarize these limited policy fields for an insurance agent: '.json_encode($facts)],
            ],
            'temperature' => 0.2,
        ])->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'No summary was returned.');
    }
}
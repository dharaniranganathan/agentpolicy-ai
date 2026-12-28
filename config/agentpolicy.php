<?php

return [
    'ai_enabled' => env('AGENTPOLICY_AI_ENABLED', false),
    'ai_api_key' => env('AGENTPOLICY_AI_API_KEY'),
    // Groq provides an OpenAI-compatible chat completions endpoint.
    'ai_base_url' => env('AGENTPOLICY_AI_BASE_URL', 'https://api.groq.com/openai/v1'),
    'ai_model' => env('AGENTPOLICY_AI_MODEL', 'openai/gpt-oss-20b'),\n    'document_ai_model' => env('AGENTPOLICY_DOCUMENT_AI_MODEL', 'meta-llama/llama-4-scout-17b-16e-instruct'),
];
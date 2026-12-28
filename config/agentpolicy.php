<?php

return [
    'ai_enabled' => env('AGENTPOLICY_AI_ENABLED', false),
    'ai_api_key' => env('AGENTPOLICY_AI_API_KEY'),
    'ai_base_url' => env('AGENTPOLICY_AI_BASE_URL', 'https://api.openai.com/v1'),
    'ai_model' => env('AGENTPOLICY_AI_MODEL', 'gpt-4o-mini'),
];
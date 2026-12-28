<?php

return [
    'ai_enabled' => env('AGENTPOLICY_AI_ENABLED', false),
    'ai_api_key' => env('AGENTPOLICY_AI_API_KEY'),
    // Groq provides an OpenAI-compatible chat completions endpoint.
    'ai_base_url' => env('AGENTPOLICY_AI_BASE_URL', 'https://api.groq.com/openai/v1'),
    'ai_model' => env('AGENTPOLICY_AI_MODEL', 'openai/gpt-oss-20b'),
    'document_ai_model' => env('AGENTPOLICY_DOCUMENT_AI_MODEL', 'qwen/qwen3.8-27b'),
    'whatsapp_token' => env('AGENTPOLICY_WHATSAPP_TOKEN'),
    'whatsapp_phone_number_id' => env('AGENTPOLICY_WHATSAPP_PHONE_NUMBER_ID'),\n    'whatsapp_api_version' => env('AGENTPOLICY_WHATSAPP_API_VERSION', 'v23.0'),
    'twilio_sid' => env('AGENTPOLICY_TWILIO_SID'),
    'twilio_token' => env('AGENTPOLICY_TWILIO_TOKEN'),
    'twilio_from' => env('AGENTPOLICY_TWILIO_FROM'),\n    'whatsapp_token' => env('AGENTPOLICY_WHATSAPP_TOKEN'),\n    'whatsapp_phone_number_id' => env('AGENTPOLICY_WHATSAPP_PHONE_NUMBER_ID'),\n    'twilio_sid' => env('AGENTPOLICY_TWILIO_SID'),\n    'twilio_token' => env('AGENTPOLICY_TWILIO_TOKEN'),\n    'twilio_from' => env('AGENTPOLICY_TWILIO_FROM'),
];

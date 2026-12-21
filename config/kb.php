<?php

return [
    'pos_base_url' => rtrim((string) env('POS_BASE_URL', ''), '/'),
    'pos_api_base' => rtrim((string) env('POS_API_BASE', ''), '/'),
    'pos_api_caller_secret' => (string) env('POS_API_CALLER_SECRET', ''),
    'accounts_base_url' => rtrim((string) env('ACCOUNTS_BASE_URL', ''), '/'),
    'machine_api_token' => (string) env('KB_MACHINE_API_TOKEN', ''),

    /*
    | OpenAI-backed KB assistant (staff + machine API).
    | Uses Laravel HTTP client — no openai-php package (Guzzle 8 conflict).
    */
    'ai' => [
        'enabled' => (bool) env('KB_AI_ENABLED', true),
        'api_key' => (string) env('OPENAI_API_KEY', ''),
        'base_url' => rtrim((string) env('OPENAI_BASE_URL', 'https://api.openai.com/v1'), '/'),
        'model' => (string) env('OPENAI_MODEL', 'gpt-4o-mini'),
        'timeout' => (int) env('OPENAI_TIMEOUT', 45),
        'max_tokens' => (int) env('OPENAI_MAX_TOKENS', 900),
        'temperature' => (float) env('OPENAI_TEMPERATURE', 0.2),
        'retrieve_limit' => (int) env('KB_AI_RETRIEVE_LIMIT', 6),
        'audience_default' => (string) env('KB_AI_AUDIENCE', 'staff'), // staff|customer
    ],
];

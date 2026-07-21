<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /**
     * OpenAI Responses API Endpoint
     */
    protected string $endpoint = 'https://api.openai.com/v1/responses';

    /**
     * Ask AgriSecure AI
     */
    public function ask(string $message): array
    {
        try {

            $response = Http::withToken(config('services.openai.api_key'))
                ->acceptJson()
                ->timeout(120)
                ->post($this->endpoint, [

                    'model' => 'gpt-5.6',

                    'input' => [

                        [
                            'role' => 'system',

                            'content' => [

                                [
                                    'type' => 'input_text',

                                    'text' => <<<PROMPT
You are AgriSecure AI.

You are an expert agricultural assistant specializing in:

- Crop diseases
- Pest diagnosis
- Fertilizer recommendations
- Irrigation
- Soil health
- Sustainable farming
- Livestock
- Nigerian agriculture
- Climate-smart agriculture

Rules:

- Give accurate advice.
- Explain simply.
- Mention risks.
- Suggest prevention.
- Never invent scientific facts.
- If uncertain, clearly say so.
PROMPT

                                ]

                            ]

                        ],

                        [
                            'role' => 'user',

                            'content' => [

                                [
                                    'type' => 'input_text',
                                    'text' => $message
                                ]

                            ]

                        ]

                    ]

                ]);

            /*
            |--------------------------------------------------------------------------
            | API Error
            |--------------------------------------------------------------------------
            */

            if (!$response->successful()) {

                Log::error('OpenAI Error', [

                    'status' => $response->status(),

                    'response' => $response->json()

                ]);

                return [

                    'success' => false,

                    'message' => 'OpenAI request failed.',

                    'error' => $response->json()

                ];

            }

            /*
            |--------------------------------------------------------------------------
            | Parse GPT-5.6 Response
            |--------------------------------------------------------------------------
            */

            $text = '';

            foreach ($response->json('output', []) as $item) {

                if (($item['type'] ?? '') !== 'message') {
                    continue;
                }

                foreach ($item['content'] ?? [] as $content) {

                    if (($content['type'] ?? '') === 'output_text') {

                        $text = $content['text'] ?? '';

                        break 2;

                    }

                }

            }

            if (empty($text)) {

                Log::warning('No AI response text found.', [

                    'response' => $response->json()

                ]);

                return [

                    'success' => false,

                    'message' => 'No response received from AI.'

                ];

            }

            /*
            |--------------------------------------------------------------------------
            | Success
            |--------------------------------------------------------------------------
            */

            return [

                'success' => true,

                'message' => trim($text),

                'model' => $response->json('model'),

                'usage' => $response->json('usage')

            ];

        } catch (Exception $e) {

            Log::error('AIService Exception', [

                'message' => $e->getMessage(),

                'trace' => $e->getTraceAsString()

            ]);

            return [

                'success' => false,

                'message' => $e->getMessage()

            ];

        }
    }
}
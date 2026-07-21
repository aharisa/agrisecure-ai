<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class ScannerService
{
    protected string $endpoint = 'https://api.openai.com/v1/responses';

    public function analyze(string $base64Image): array
    {
        try {

            $response = Http::withToken(
                config('services.openai.api_key')
            )
            ->timeout(180)
            ->post($this->endpoint, [

                "model" => "gpt-5.6",

                "input" => [

                    [
                        "role" => "system",
                        "content" => [

                            [
                                "type" => "input_text",
                                "text" => <<<PROMPT
You are AgriSecure AI.

You are created by Ahmad Muhammad Jatau,
Student at NGIT Software Solution Gombe.

You are an expert in:

- Plant diseases
- Plant pathology
- Pest identification
- Nigerian agriculture
- Tropical farming
- Soil science
- Fertilizer recommendations
- Irrigation planning

Analyze the crop image carefully.

Return ONLY valid JSON.

{
  "crop_name":"",
  "healthy":true,
  "disease":"",
  "confidence":0,
  "severity":"",
  "symptoms":[],
  "causes":[],
  "treatment":[],
  "prevention":[],
  "fertilizer":[],
  "irrigation":"",
  "notes":""
}
PROMPT
                            ],

                        ],

                    ],

                    [

                        "role" => "user",

                        "content" => [

                            [
                                "type" => "input_text",
                                "text" => "Analyze this crop leaf carefully and return ONLY valid JSON."
                            ],

                            [
                                "type" => "input_image",
                                "image_url" => "data:image/jpeg;base64," . $base64Image
                            ]

                        ]

                    ]

                ]

            ]);

            if (!$response->successful()) {

                return [

                    'success' => false,

                    'status' => $response->status(),

                    'message' => data_get(
                        $response->json(),
                        'error.message',
                        'Unable to analyze image.'
                    ),

                    'raw' => $response->json(),

                ];

            }

            $jsonResponse = $response->json();

            /*
            |--------------------------------------------------------------------------
            | GPT-5 Response Parser
            |--------------------------------------------------------------------------
            */

            $text = null;

            // New Responses API
            if (isset($jsonResponse['output'])) {

                foreach ($jsonResponse['output'] as $output) {

                    if (
                        isset($output['type']) &&
                        $output['type'] === 'message'
                    ) {

                        foreach ($output['content'] as $content) {

                            if (
                                isset($content['type']) &&
                                $content['type'] === 'output_text'
                            ) {

                                $text = $content['text'];
                                break 2;

                            }

                        }

                    }

                }

            }

            // Fallback
            if (!$text && isset($jsonResponse['output_text'])) {

                $text = $jsonResponse['output_text'];

            }

            // Chat Completions fallback
            if (
                !$text &&
                isset($jsonResponse['choices'][0]['message']['content'])
            ) {

                $text = $jsonResponse['choices'][0]['message']['content'];

            }

            if (!$text) {

                return [

                    'success' => false,

                    'message' => 'No AI response received.',

                    'raw' => $jsonResponse,

                ];

            }

            $json = json_decode($text, true);

            if (json_last_error() !== JSON_ERROR_NONE) {

                return [

                    'success' => false,

                    'message' => 'AI returned invalid JSON.',

                    'raw' => $text

                ];

            }

            return [

                'success' => true,

                'data' => $json

            ];

        } catch (Exception $e) {

            return [

                'success' => false,

                'message' => $e->getMessage(),

                'raw' => $e->getTraceAsString(),

            ];

        }

    }
}
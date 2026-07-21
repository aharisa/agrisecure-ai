<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CropAnalysisService
{
    public function analyze(string $image): array
    {
        try {

            $response = Http::withToken(config('services.openai.api_key'))
                ->timeout(180)
                ->acceptJson()
                ->post(
                    'https://api.openai.com/v1/responses',
                    [

                        "model" => "gpt-4.1",

                        "input" => [

                            [

                                "role" => "user",

                                "content" => [

                                    [

                                        "type" => "input_text",

                                        "text" => <<<PROMPT
You are AgriSecure AI.

You are an agricultural expert.

Analyze this crop image carefully.

Return ONLY valid JSON.

{
  "crop_name":"",
  "crop_type":"",
  "healthy":true,
  "disease":"",
  "confidence":98,
  "severity":"Low",
  "symptoms":[],
  "treatment":[],
  "prevention":[],
  "fertilizer":[],
  "irrigation":"",
  "notes":""
}
PROMPT

                                    ],

                                    "type" => "input_image",
                                    "image_url" => $image
                                    ]
                                    [

                                ]

                            ]

                        ]

                    ]
                );

            /*
            |--------------------------------------------------------------------------
            | Request Failed
            |--------------------------------------------------------------------------
            */

            if (!$response->successful()) {

                Log::error("OpenAI Error", [

                    "status" => $response->status(),

                    "body" => $response->body()

                ]);

                return [

                    "success" => false,

                    "message" => "Unable to contact OpenAI.",

                    "error" => $response->json()

                ];

            }

            $json = $response->json();

            /*
            |--------------------------------------------------------------------------
            | Extract Text
            |--------------------------------------------------------------------------
            */

            $text = data_get($json, "output.0.content.0.text");

            if (!$text) {

                Log::error("OpenAI Empty Response", $json);

                return [

                    "success" => false,

                    "message" => "AI returned an empty response."

                ];

            }

            /*
            |--------------------------------------------------------------------------
            | Remove Markdown
            |--------------------------------------------------------------------------
            */

            $text = trim($text);

            $text = preg_replace('/^```json/i', '', $text);

            $text = preg_replace('/^```/', '', $text);

            $text = preg_replace('/```$/', '', $text);

            $text = trim($text);

            $analysis = json_decode($text, true);

            if (!$analysis) {

                Log::error("Invalid JSON", [

                    "response" => $text

                ]);

                return [

                    "success" => false,

                    "message" => "AI returned invalid JSON."

                ];

            }

            /*
            |--------------------------------------------------------------------------
            | Defaults
            |--------------------------------------------------------------------------
            */

            $analysis["crop_name"] ??= "Unknown";

            $analysis["crop_type"] ??= "Unknown";

            $analysis["healthy"] ??= true;

            $analysis["disease"] ??= "None";

            $analysis["confidence"] ??= 90;

            $analysis["severity"] ??= "Low";

            $analysis["symptoms"] ??= [];

            $analysis["treatment"] ??= [];

            $analysis["prevention"] ??= [];

            $analysis["fertilizer"] ??= [];

            $analysis["irrigation"] ??= "";

            $analysis["notes"] ??= "";

            return [

                "success" => true,

                "analysis" => $analysis

            ];

        }

        catch (\Throwable $e) {

            Log::error("CropAnalysis Exception", [

                "message" => $e->getMessage(),

                "line" => $e->getLine(),

                "file" => $e->getFile()

            ]);

            return [

                "success" => false,

                "message" => $e->getMessage()

            ];

        }

    }
}
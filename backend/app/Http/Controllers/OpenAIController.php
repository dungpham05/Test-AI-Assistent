<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OpenAIController extends Controller
{
    public function handle(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $apiKey = config('services.openai.key');

        if (empty($apiKey)) {
            return response()->json([
                'message' => 'OpenAI API key is not configured. Please set OPENAI_API_KEY in .env.',
            ], 500, $this->corsHeaders());
        }

        $userInput = trim($request->input('content'));

        $systemPrompt = <<<PROMPT
You are a prompt correction assistant.

Your responsibilities:
- Fix spelling mistakes.
- Fix grammar mistakes.
- Rewrite the text into a clear AI prompt.
- Keep the original meaning.
- Improve readability.
- Return only the corrected prompt.
- Do not explain your changes.
- Do not add markdown.
- Do not add quotes.
PROMPT;

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->post(
                config('services.openai.url') . '/responses',
                [
                    'model' => 'gpt-4o-mini',
                    'input' => [
                        [
                            'role' => 'system',
                            'content' => $systemPrompt,
                        ],
                        [
                            'role' => 'user',
                            'content' => $userInput,
                        ],
                    ],
                    'temperature' => 0.2,
                    'max_output_tokens' => 300,
                ]
            );

        if ($response->failed()) {
            return response()->json([
                'message' => 'The OpenAI request failed.',
                'details' => $response->body(),
            ], $response->status() ?: 500, $this->corsHeaders());
        }

        $output = $this->extractText($response->json());

        return response()->json([
            'corrected' => trim($output),
        ], 200, $this->corsHeaders());
    }

    protected function extractText(array $response): string
    {
        $texts = [];

        foreach ($response['output'] ?? [] as $output) {
            foreach ($output['content'] ?? [] as $content) {
                if (!empty($content['text'])) {
                    $texts[] = $content['text'];
                }
            }
        }

        return trim(implode("\n", $texts));
    }

    protected function corsHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Accept',
        ];
    }
}

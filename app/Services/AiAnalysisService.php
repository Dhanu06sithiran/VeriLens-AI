<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
class AiAnalysisService
{
    public function analyze(string $text): array
    {
        $provider = config('services.ai_provider', env('AI_PROVIDER', 'gemini'));
        if ($provider === 'openai' && config('services.openai.key')) {
            return $this->analyzeWithOpenAi($text);
        } elseif ($provider === 'gemini' && config('services.gemini.key')) {
            return $this->analyzeWithGemini($text);
        } elseif ($provider === 'groq' && config('services.groq.key')) {
            return $this->analyzeWithGroq($text);
        } elseif ($provider === 'grok' && config('services.grok.key')) {
            return $this->analyzeWithGrok($text);
        }
        return $this->mockAnalysis($text);
    }
    private function analyzeWithGroq(string $text): array
    {
        try {
            $prompt = $this->buildPrompt($text);
            $apiKey = config('services.groq.key');
            $baseUrl = config('services.groq.base_url', 'https://api.groq.com/openai/v1');
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post($baseUrl . '/chat/completions', [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an elite cybersecurity and fact-checking AI. You analyze news for authenticity and output ONLY raw JSON.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.2,
                'response_format' => ['type' => 'json_object']
            ]);
            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                return $this->parseResponse($content);
            }
            Log::error('Groq API failed: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Groq Error: ' . $e->getMessage());
        }
        return $this->mockAnalysis($text);
    }
    private function analyzeWithGrok(string $text): array
    {
        try {
            $prompt = $this->buildPrompt($text);
            $apiKey = config('services.grok.key');
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.x.ai/v1/chat/completions', [
                'model' => 'grok-3-latest',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an elite cybersecurity and fact-checking AI. You analyze news for authenticity and output ONLY raw JSON.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.2,
                'response_format' => ['type' => 'json_object']
            ]);
            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                return $this->parseResponse($content);
            }
            Log::error('Grok API failed: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Grok Error: ' . $e->getMessage());
        }
        return $this->mockAnalysis($text);
    }
    private function analyzeWithOpenAi(string $text): array
    {
        try {
            $prompt = $this->buildPrompt($text);
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.key'),
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an elite cybersecurity and fact-checking AI. You analyze news for authenticity and output ONLY raw JSON.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.2,
                'response_format' => ['type' => 'json_object']
            ]);
            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                return $this->parseResponse($content);
            }
        } catch (\Exception $e) {
            Log::error('OpenAI Error: ' . $e->getMessage());
        }
        return $this->mockAnalysis($text);
    }
    private function analyzeWithGemini(string $text): array
    {
        try {
            $prompt = $this->buildPrompt($text);
            $apiKey = config('services.gemini.key');
            $response = Http::withHeaders([
                'X-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => 'You are an elite cybersecurity and fact-checking AI. Output ONLY raw JSON. ' . $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'responseMimeType' => 'application/json'
                ]
            ]);
            if ($response->successful()) {
                $content = $response->json()['candidates'][0]['content']['parts'][0]['text'];
                return $this->parseResponse($content);
            }
        } catch (\Exception $e) {
            Log::error('Gemini Error: ' . $e->getMessage());
        }
        return $this->mockAnalysis($text);
    }
    private function buildPrompt(string $text): string
    {
        return "You are an elite, highly advanced fact-checking AI supporting English, Tamil, and Sinhala.\n" .
        "Your FIRST task, before anything else, is a GATE CHECK: decide whether the submitted content is actually NEWS-RELATED " .
        "(a news article, headline, news claim, press statement, or a social media post describing a real-world event).\n" .
        "Content such as source code, SQL queries, programming snippets, recipes, poems, song lyrics, random/unrelated text, " .
        "greetings, or general conversation is NOT news-related.\n\n" .
        "GATE RULE:\n" .
        "- If the content is NOT news-related, you MUST respond with ONLY this JSON object and nothing else:\n" .
        "{\n" .
        "  \"status\": \"not_news\",\n" .
        "  \"result_status\": \"uncertain\",\n" .
        "  \"real_percentage\": 0,\n" .
        "  \"fake_percentage\": 0,\n" .
        "  \"confidence_level\": 0,\n" .
        "  \"accuracy_level\": 0,\n" .
        "  \"ai_explanation\": {\n" .
        "      \"reason\": \"The submitted content does not appear to be news-related, so a credibility report cannot be generated.\",\n" .
        "      \"evidence\": \"\",\n" .
        "      \"suggestion\": \"Please submit a news article, headline, claim, or a related image/URL.\"\n" .
        "  },\n" .
        "  \"detected_keywords\": []\n" .
        "}\n" .
        "Do NOT force a Real/Fake verdict on non-news content, even if it looks factually correct or well-formed.\n\n" .
        "Example 1:\nInput: \"SELECT * FROM users WHERE id=1;\"\nOutput: {\"status\": \"not_news\", \"result_status\": \"uncertain\", \"real_percentage\": 0, \"fake_percentage\": 0, \"confidence_level\": 0, \"accuracy_level\": 0, \"ai_explanation\": {\"reason\": \"This is a SQL code snippet, not a news item.\", \"evidence\": \"\", \"suggestion\": \"Please submit a news article, headline, or claim.\"}, \"detected_keywords\": []}\n" .
        "Example 2:\nInput: \"The government announced a new policy today regarding public transport.\"\nOutput: {\"status\": \"news\", \"result_status\": \"real\", ...}\n\n" .
        "- If the content IS news-related, proceed with the full analysis below and set \"status\": \"news\" in your response.\n\n" .
        "Instructions for news content:\n" .
        "1. MULTILINGUAL AUTO-DETECTION: Detect the language of the input (English, Tamil, or Sinhala). You MUST analyze the facts and provide the final structured output ('reason', 'evidence', 'suggestion') in the EXACT SAME LANGUAGE as the user's input to preserve context. Do NOT translate the output to English if the user typed in Tamil or Sinhala.\n" .
        "2. STRICT FACT-CHECKING: Cross-reference the claim against your internal knowledge base of established facts. If the claim contradicts known facts, you MUST classify it as 'fake'.\n" .
        "3. SCORING METRICS: \n" .
        "   - 'real_percentage' and 'fake_percentage' MUST sum to 100.\n" .
        "   - If the claim is demonstrably false, 'fake_percentage' should be high (e.g., 90-100).\n" .
        "   - 'confidence_level' (0-100) must reflect your certainty in the assessment. Be realistic.\n" .
        "4. DETAILED EXPLANATION FORMAT: The 'ai_explanation' field MUST be a JSON object containing three fields: 'reason', 'evidence', and 'suggestion'.\n" .
        "   - 'reason': Detailed, completely original, context-aware explanation of why the AI reached this conclusion based on factual information (in the user's input language).\n" .
        "   - 'evidence': List of supporting evidence or factual points using markdown bullet points (in the user's input language).\n" .
        "   - 'suggestion': Recommendation on how the user can verify the claim (in the user's input language).\n\n" .
        "Return EXACTLY the following JSON structure and nothing else:\n" .
        "{\n" .
        "  \"status\": \"news\",\n" .
        "  \"result_status\": \"real|fake|uncertain\",\n" .
        "  \"real_percentage\": 0-100,\n" .
        "  \"fake_percentage\": 0-100,\n" .
        "  \"confidence_level\": 0-100,\n" .
        "  \"accuracy_level\": 0-100,\n" .
        "  \"ai_explanation\": {\n" .
        "      \"reason\": \"...\",\n" .
        "      \"evidence\": \"...\",\n" .
        "      \"suggestion\": \"...\"\n" .
        "  },\n" .
        "  \"detected_keywords\": [\"keyword1\", \"keyword2\"]\n" .
        "}\n\n" .
        "Only output valid JSON. Do not add any text outside the JSON object.\n\n" .
        "Claim to analyze: " . $text;
    }
    private function parseResponse(string $jsonText): array
    {
        // Remove markdown formatting if the LLM wraps the JSON in ```json ... ```
        $cleanJson = preg_replace('/```(?:json)?\s*(.*?)\s*```/s', '$1', trim($jsonText));
        
        $data = json_decode($cleanJson, true);
        if (!$data) {
            return $this->mockAnalysis("Failed to parse AI response: " . substr($jsonText, 0, 100));
        }

        // GATE: if the AI decided the content is not news-related, do not force a Real/Fake verdict.
        $isNews = strtolower($data['status'] ?? 'news') !== 'not_news';

        return [
            'is_news' => $isNews,
            'result_status' => strtolower($data['result_status'] ?? 'uncertain'),
            'real_percentage' => (int) ($data['real_percentage'] ?? ($isNews ? 50 : 0)),
            'fake_percentage' => (int) ($data['fake_percentage'] ?? ($isNews ? 50 : 0)),
            'confidence_level' => (int) ($data['confidence_level'] ?? 0),
            'accuracy_level' => (int) ($data['accuracy_level'] ?? 0),
            'ai_explanation' => isset($data['ai_explanation']) && is_array($data['ai_explanation']) ? json_encode($data['ai_explanation']) : (is_string($data['ai_explanation']) ? $data['ai_explanation'] : '{}'),
            'detected_keywords' => json_encode($data['detected_keywords'] ?? [])
        ];
    }
    private function mockAnalysis(string $text): array
    {
        $status = 'uncertain';
        
        $explanation = [
            'reason' => "The system is currently operating in Offline/Mock mode because no valid API key was found in the `.env` file, or the API request failed. Real AI reasoning cannot be generated.",
            'evidence' => "- API Keys missing or invalid.\n- Falling back to default system logic.",
            'suggestion' => "CRITICAL: You must open your `.env` file and set `OPENAI_API_KEY` or `GEMINI_API_KEY` to activate the real GPT-4 fact-checking engine."
        ];
        return [
            'is_news' => true,
            'result_status' => $status,
            'real_percentage' => 50,
            'fake_percentage' => 50,
            'confidence_level' => 0,
            'accuracy_level' => 0,
            'ai_explanation' => json_encode($explanation),
            'detected_keywords' => json_encode(['mock', 'offline', 'api-missing'])
        ];
    }
    public function chat(string $message): string
    {
        $provider = config('services.ai_provider', env('AI_PROVIDER', 'gemini'));
        $systemPrompt = "You are a News AI Assistant. Your sole purpose is to provide news updates, fact-check claims, and summarize current events based on reliable, real-world information. You must ONLY answer news-related questions.\n\nCapabilities:\n1. Answer questions about current news and events.\n2. Verify whether a news story is real or fake and explicitly provide the authenticity status (Real/Fake).\n3. Explain details including what happened, where it happened, when it happened, who was involved, and the latest updates.\n4. Provide a clear summary of the news.\n\nIf the user asks anything unrelated to news (such as general knowledge, programming, mathematics, entertainment, personal questions, or any other non-news topic), you MUST refuse to answer. In such cases, you MUST respond EXACTLY with this message: \"I'm a News AI Assistant. I can only answer questions related to news, current events, and news verification. Please ask a news-related question.\". Do not include any other text. Keep responses concise and reply in the same language as the user's input.";
        try {
            if ($provider === 'openai' && config('services.openai.key')) {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('services.openai.key'),
                ])->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $message]
                    ],
                    'temperature' => 0.5,
                ]);
                if ($response->successful()) {
                    return $response->json()['choices'][0]['message']['content'];
                }
            } elseif ($provider === 'gemini' && config('services.gemini.key')) {
                $response = Http::withHeaders([
                    'X-goog-api-key' => config('services.gemini.key'),
                    'Content-Type' => 'application/json',
                ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $systemPrompt . "\nUser: " . $message]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.5,
                    ]
                ]);
                if ($response->successful()) {
                    return $response->json()['candidates'][0]['content']['parts'][0]['text'];
                }
                Log::error('Gemini chat API failed: ' . $response->body());
            } elseif ($provider === 'groq' && config('services.groq.key')) {
                $baseUrl = config('services.groq.base_url', 'https://api.groq.com/openai/v1');
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('services.groq.key'),
                    'Content-Type' => 'application/json',
                ])->post($baseUrl . '/chat/completions', [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $message]
                    ],
                    'temperature' => 0.5,
                ]);
                if ($response->successful()) {
                    return $response->json()['choices'][0]['message']['content'];
                }
                Log::error('Groq chat API failed: ' . $response->body());
            } elseif ($provider === 'grok' && config('services.grok.key')) {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('services.grok.key'),
                    'Content-Type' => 'application/json',
                ])->post('https://api.x.ai/v1/chat/completions', [
                    'model' => 'grok-3-latest',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $message]
                    ],
                    'temperature' => 0.5,
                ]);
                if ($response->successful()) {
                    return $response->json()['choices'][0]['message']['content'];
                }
                Log::error('Grok chat API failed: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Chat API Error: ' . $e->getMessage());
        }
        // Fallback mock logic if API fails or is not configured
        $lowercaseMsg = strtolower($message);
        if (str_contains($lowercaseMsg, 'hello') || str_contains($lowercaseMsg, 'hi')) {
            return "Hello! I am your AI News Assistant. You can ask me to verify news or summarize current events. (Offline Mode)";
        } elseif (str_contains($lowercaseMsg, 'news') || str_contains($lowercaseMsg, 'update')) {
            return "Based on verified sources, the top news right now includes global technological advancements and local economic updates. (Offline Mode)";
        } else {
            return "I'm a News AI Assistant. I can only answer questions related to news, current events, and news verification. Please ask a news-related question.";
        }
    }
}
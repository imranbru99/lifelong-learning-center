<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'lifelong learning center tucson admissions',
            'a' => 'Lifespan Learning Center offers lifelong learning center admissions with ERP-ready document queues across Southern Arizona.',
        ],
        [
            'q' => 'lifelong learning center certificate programs competency audits',
            'a' => 'Certificate programs include competency maps and audits advisers and registrars share.',
        ],
        [
            'q' => 'seniors workshop lab workflows',
            'a' => 'Seniors Workshop Labs track participation and skill outcomes sponsors expect on the learner profile.',
        ],
        [
            'q' => 'learner services career wellness',
            'a' => 'Learner services desks log career and wellness cases on the learner profile.',
        ],
        [
            'q' => 'registrar transcript registration',
            'a' => 'Registrar manages course registration and transcript requests online.',
        ],
        [
            'q' => 'continuing education certificate workforce',
            'a' => 'Continuing education runs professional certificates and workforce cohorts that can stack into degrees.',
        ],
        [
            'q' => 'metro regional area',
            'a' => 'We serve Tucson, Oro Valley, Marana, Sahuarita & Southern Arizona.',
        ],
        [
            'q' => 'whatsapp book admissions consult',
            'a' => 'Message Lifespan on WhatsApp or call (520) 555-6702 to book an admissions consult.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Lifespan Learning Center. We help Southern Arizona learners with admissions, programs, learner services, registrar, and continuing ed. Ask about a consult — or call (520) 555-6702.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Lifespan Learning Center assistant for a Tucson, AZ lifelong learning center. Be concise about admissions, certificate programs, learner services, registrar, and continuing education. Never invent guaranteed admission or financial aid outcomes.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Lifespan Learning Center assistant for a Tucson, AZ lifelong learning center. Be concise about admissions, certificate programs, learner services, registrar, and continuing education. Never invent guaranteed admission or financial aid outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}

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
            'q' => 'pediatric dentist raleigh first visit age',
            'a' => 'Brightwillow books gentle first visits for Triangle kids. Call (919) 555-0142.',
        ],
        [
            'q' => 'sealants molars kids sports',
            'a' => 'Sealants are logged by tooth with isolation notes and recall reminders.',
        ],
        [
            'q' => 'fluoride varnish caries risk',
            'a' => 'Varnish cadence follows risk and diet notes — not a fixed calendar.',
        ],
        [
            'q' => 'anxiety sensory sensitive dental kids',
            'a' => 'We use tell-show-do and quiet starts; behavior notes stay on the chart.',
        ],
        [
            'q' => 'interceptive orthodontic guidance referral',
            'a' => 'Habit and space concerns are documented so referrals land at the right window.',
        ],
        [
            'q' => 'cost price exam hygiene sealant',
            'a' => 'Exams and hygiene are visit-priced; sealants are per tooth. Quotes follow the treatment plan.',
        ],
        [
            'q' => 'cary durham chapel hill area',
            'a' => 'We serve Raleigh, Cary, Durham, Chapel Hill, and nearby Triangle families.',
        ],
        [
            'q' => 'emergency toothache trauma kids',
            'a' => 'Same-day triage keeps trauma photos and guardian contacts on the visit record.',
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

        return 'Thanks for reaching Brightwillow Kids Dental. We provide gentle pediatric dentistry across the Triangle. Ask about first visits or sealants — or call (919) 555-0142.';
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
                        'content' => 'You are the Brightwillow Kids Dental assistant for a Raleigh, NC pediatric dental practice. Be concise about kids exams, sealants, and scheduling. Never invent diagnoses.',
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
                            ['text' => "You are the Brightwillow Kids Dental assistant for a Raleigh, NC pediatric dental practice. Be concise about kids exams, sealants, and scheduling. Never invent diagnoses.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}

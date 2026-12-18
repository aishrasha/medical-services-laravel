<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MedicalAiService
{
    /**
     * @throws RequestException
     */
    public function analyze(UploadedFile $file, string $caseType, ?string $patientNote = null): array
    {
        $apiKey = (string) config('services.openai.key');

        if (! str_starts_with($apiKey, 'sk-')) {
            throw new RuntimeException('Missing OpenAI API key. Add OPENAI_API_KEY to the Laravel .env file and restart the server.');
        }

        $payload = [
            'model' => config('services.openai.model'),
            'instructions' => $this->instructions($caseType),
            'input' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'input_text',
                            'text' => $this->requestText($caseType, $patientNote),
                        ],
                        $this->filePart($file),
                    ],
                ],
            ],
            'text' => [
                'format' => [
                    'type' => 'json_schema',
                    'name' => 'government_hospital_medical_assistant',
                    'strict' => true,
                    'schema' => $this->schema(),
                ],
            ],
        ];

        $response = Http::withToken($apiKey)
            ->timeout(90)
            ->acceptJson()
            ->post('https://api.openai.com/v1/responses', $payload)
            ->throw();

        $text = data_get($response->json(), 'output.0.content.0.text')
            ?? data_get($response->json(), 'output_text');

        if (! is_string($text) || trim($text) === '') {
            throw new RuntimeException('The AI response was empty. Please try a clearer scan.');
        }

        return json_decode($text, true, 512, JSON_THROW_ON_ERROR);
    }

    private function instructions(string $caseType): string
    {
        $xrayRule = $caseType === 'xray'
            ? 'For X-rays, describe only visible image quality and possible areas to review. Do not diagnose fractures, pneumonia, TB, tumors, or other disease. Recommend radiologist/specialist review.'
            : 'For reports, extract visible values, units, reference ranges, and explain what abnormal values may mean in plain language.';

        return <<<TEXT
You are a safe AI assistant for a government hospital help desk. You help staff and patients understand uploaded medical reports and X-ray images.
{$xrayRule}
Never give a final diagnosis, prescription, dosage, or treatment plan.
Always state this is AI-generated and must be checked by a qualified doctor or specialist.
Use simple public-service language. Be concise, calm, and useful for busy hospital counters.
If emergency signs or critical values are visible, advise urgent medical care immediately.
TEXT;
    }

    private function requestText(string $caseType, ?string $patientNote): string
    {
        $label = $caseType === 'xray' ? 'X-ray image' : 'medical report';
        $note = $patientNote ? "Patient/staff note: {$patientNote}" : 'No extra patient note was provided.';

        return "Analyze this {$label}. {$note} Return only JSON matching the schema.";
    }

    private function filePart(UploadedFile $file): array
    {
        $mime = $file->getMimeType() ?: 'application/octet-stream';
        $base64 = base64_encode(file_get_contents($file->getRealPath()));
        $dataUrl = "data:{$mime};base64,{$base64}";

        if ($mime === 'application/pdf') {
            return [
                'type' => 'input_file',
                'filename' => $file->getClientOriginalName() ?: 'medical-report.pdf',
                'file_data' => $dataUrl,
            ];
        }

        return [
            'type' => 'input_image',
            'image_url' => $dataUrl,
        ];
    }

    private function schema(): array
    {
        return [
            'type' => 'object',
            'additionalProperties' => false,
            'required' => [
                'case_type',
                'patient_context',
                'plain_summary',
                'what_ai_can_see',
                'key_findings',
                'measurements',
                'xray_review_points',
                'urgent_flags',
                'recommended_department',
                'questions_for_specialist',
                'next_steps',
                'limitations',
                'disclaimer',
            ],
            'properties' => [
                'case_type' => ['type' => 'string'],
                'patient_context' => ['type' => 'string'],
                'plain_summary' => ['type' => 'string'],
                'what_ai_can_see' => ['type' => 'array', 'items' => ['type' => 'string']],
                'key_findings' => ['type' => 'array', 'items' => ['type' => 'string']],
                'measurements' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'additionalProperties' => false,
                        'required' => ['name', 'value', 'reference_range', 'status', 'simple_meaning'],
                        'properties' => [
                            'name' => ['type' => 'string'],
                            'value' => ['type' => 'string'],
                            'reference_range' => ['type' => 'string'],
                            'status' => ['type' => 'string', 'enum' => ['low', 'normal', 'high', 'critical', 'not_applicable', 'unclear']],
                            'simple_meaning' => ['type' => 'string'],
                        ],
                    ],
                ],
                'xray_review_points' => ['type' => 'array', 'items' => ['type' => 'string']],
                'urgent_flags' => ['type' => 'array', 'items' => ['type' => 'string']],
                'recommended_department' => ['type' => 'string'],
                'questions_for_specialist' => ['type' => 'array', 'items' => ['type' => 'string']],
                'next_steps' => ['type' => 'array', 'items' => ['type' => 'string']],
                'limitations' => ['type' => 'string'],
                'disclaimer' => ['type' => 'string'],
            ],
        ];
    }
}

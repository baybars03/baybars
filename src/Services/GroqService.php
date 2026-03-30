<?php

namespace App\Services;

class GroqService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/services.php';
        $this->apiKey = $config['groq']['api_key'];
        $this->model = $config['groq']['model'];
        $this->baseUrl = $config['groq']['base_url'];
    }

    public function chat(array $messages, float $temperature = 0.7, int $maxTokens = 1024): ?string
    {
        $systemPrompt = [
            'role' => 'system',
            'content' => 'Sen bir YKS kocluk uzmanisin. Lise ogrencilerine ders calisma plani olusturma, sinav stratejisi gelistirme ve motivasyon destegi konularinda yardimci oluyorsun. Turkce konusuyorsun. Ogrencinin profil bilgilerine gore kisisellestirilmis oneriler sunuyorsun. Samimi ama profesyonel bir dil kullan. Cevaplarini acik ve anlasilir tut.',
        ];

        $allMessages = array_merge([$systemPrompt], $messages);

        $payload = [
            'model' => $this->model,
            'messages' => $allMessages,
            'temperature' => $temperature,
            'max_tokens' => $maxTokens,
        ];

        $response = $this->makeRequest('/chat/completions', $payload);

        if ($response && isset($response['choices'][0]['message']['content'])) {
            return $response['choices'][0]['message']['content'];
        }

        return null;
    }

    public function generateStudyPlan(array $studentInfo): ?string
    {
        $prompt = sprintf(
            "Asagidaki ogrenci icin detayli bir haftalik ders calisma plani olustur:\n\n" .
            "Sinif: %s\n" .
            "Hedef Bolum: %s\n" .
            "Guclu Yonleri: %s\n" .
            "Zayif Yonleri: %s\n\n" .
            "Plani JSON formatinda olustur. Her gun icin gorevler belirle. " .
            "Format: {\"tasks\": [{\"title\": \"...\", \"description\": \"...\", \"day\": 1, \"duration_minutes\": 60}]}",
            $studentInfo['grade'] ?? 'Belirtilmemis',
            $studentInfo['target_department'] ?? 'Belirtilmemis',
            $studentInfo['strengths'] ?? 'Belirtilmemis',
            $studentInfo['weaknesses'] ?? 'Belirtilmemis'
        );

        $messages = [
            ['role' => 'user', 'content' => $prompt],
        ];

        return $this->chat($messages, 0.5, 2048);
    }

    private function makeRequest(string $endpoint, array $data): ?array
    {
        $url = $this->baseUrl . $endpoint;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response) {
            error_log("Groq API error: HTTP {$httpCode} - {$response}");
            return null;
        }

        return json_decode($response, true);
    }
}

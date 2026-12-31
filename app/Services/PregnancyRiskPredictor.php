<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PregnancyRiskPredictor
{
    /**
     * Send validated 11 features to the Python FastAPI REST endpoint.
     *
     * @param  array<string, int|float>  $features
     * @return array{
     *     status: string,
     *     risk_level?: string,
     *     probabilities?: array<string, float>|null,
     *     message?: string
     * }
     */
    public function predict(array $features): array
    {
        $baseUrl = rtrim((string) config('ml.api_url', 'http://127.0.0.1:8001'), '/');
        $endpoint = '/' . ltrim((string) config('ml.predict_endpoint', '/predict'), '/');
        $url = $baseUrl . $endpoint;
        $timeout = (int) config('ml.timeout_seconds', 10);

        $payload = [
            'Age' => (float) $features['age'],
            'SystolicBP' => (float) $features['systolic_bp'],
            'DiastolicBP' => (float) $features['diastolic_bp'],
            'BS' => (float) $features['bs'],
            'BodyTemp' => (float) $features['body_temp'],
            'BMI' => (float) $features['bmi'],
            'Previous Complications' => (int) $features['previous_complications'],
            'Preexisting Diabetes' => (int) $features['preexisting_diabetes'],
            'Gestational Diabetes' => (int) $features['gestational_diabetes'],
            'Mental Health' => (int) $features['mental_health'],
            'HeartRate' => (float) $features['heart_rate'],
        ];

        try {
            $response = Http::timeout($timeout)
                ->acceptJson()
                ->asJson()
                ->post($url, $payload);

            $data = $response->json();

            if ($response->successful() && is_array($data) && ($data['status'] ?? '') === 'ok') {
                return [
                    'status' => 'ok',
                    'risk_level' => (string) ($data['risk_level'] ?? ''),
                    'probabilities' => $data['probabilities'] ?? null,
                ];
            }

            if (is_array($data) && isset($data['status'], $data['message'])) {
                return [
                    'status' => (string) $data['status'],
                    'message' => (string) $data['message'],
                ];
            }

            Log::warning('Unexpected ML API response', [
                'url' => $url,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'status' => 'error',
                'message' => 'Layanan Python API mengembalikan respons yang tidak valid.',
            ];
        } catch (ConnectionException $e) {
            Log::warning('Cannot connect to ML API', ['url' => $url, 'error' => $e->getMessage()]);

            return [
                'status' => 'api_unavailable',
                'message' => "Tidak dapat terhubung ke server Python FastAPI ({$url}). Pastikan layanan API sudah dijalankan.",
            ];
        } catch (\Throwable $e) {
            Log::error('Unexpected ML API client error', ['url' => $url, 'error' => $e->getMessage()]);

            return [
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menghubungi layanan prediksi Python API.',
            ];
        }
    }
}

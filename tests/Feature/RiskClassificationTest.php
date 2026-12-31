<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RiskClassificationTest extends TestCase
{
    public function test_input_page_renders_all_eleven_features_and_disclaimer(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Formulir Data Kesehatan');
        $response->assertSee('age');
        $response->assertSee('systolic_bp');
        $response->assertSee('diastolic_bp');
        $response->assertSee('bs');
        $response->assertSee('body_temp');
        $response->assertSee('bmi');
        $response->assertSee('previous_complications');
        $response->assertSee('preexisting_diabetes');
        $response->assertSee('gestational_diabetes');
        $response->assertSee('mental_health');
        $response->assertSee('heart_rate');
        $response->assertSee('bukan diagnosis medis');
    }

    public function test_result_page_shows_empty_state_when_visited_directly(): void
    {
        $response = $this->get('/hasil');

        $response->assertStatus(200);
        $response->assertSee('Belum ada data skrining yang diproses');
    }

    public function test_validation_rejects_empty_submission_and_invalid_blood_pressure(): void
    {
        $response = $this->post('/prediksi', [
            'age' => 28,
            'systolic_bp' => 90,
            'diastolic_bp' => 110,
        ]);

        $response->assertSessionHasErrors([
            'diastolic_bp',
            'bs',
            'body_temp',
            'bmi',
            'previous_complications',
            'preexisting_diabetes',
            'gestational_diabetes',
            'mental_health',
            'heart_rate',
        ]);
    }

    public function test_valid_submission_handles_untrained_model_response_from_api(): void
    {
        Http::fake([
            '*/predict' => Http::response([
                'status' => 'model_not_ready',
                'message' => 'Model hasil training Google Colab belum tersedia di server API.',
            ], 503),
        ]);

        $payload = [
            'age' => 28,
            'systolic_bp' => 120,
            'diastolic_bp' => 80,
            'bs' => 7.5,
            'body_temp' => 98.6,
            'bmi' => 24.5,
            'previous_complications' => '0',
            'preexisting_diabetes' => '0',
            'gestational_diabetes' => '0',
            'mental_health' => '0',
            'heart_rate' => 76,
        ];

        $response = $this->followingRedirects()->post('/prediksi', $payload);

        $response->assertStatus(200);
        $response->assertSee('Model Prediksi Belum Siap');
        $response->assertSee('Data Input yang Digunakan');
        $response->assertSee('bukan diagnosis medis');
    }

    public function test_valid_submission_handles_offline_api_honestly(): void
    {
        Http::fake([
            '*/predict' => Http::failedConnection('Connection refused'),
        ]);

        $payload = [
            'age' => 28,
            'systolic_bp' => 120,
            'diastolic_bp' => 80,
            'bs' => 7.5,
            'body_temp' => 98.6,
            'bmi' => 24.5,
            'previous_complications' => '0',
            'preexisting_diabetes' => '0',
            'gestational_diabetes' => '0',
            'mental_health' => '0',
            'heart_rate' => 76,
        ];

        $response = $this->followingRedirects()->post('/prediksi', $payload);

        $response->assertStatus(200);
        $response->assertSee('Tidak dapat terhubung ke server Python FastAPI');
    }

    public function test_result_page_sends_eleven_features_and_renders_prediction(): void
    {
        Http::fake([
            '*/predict' => Http::response([
                'status' => 'ok',
                'risk_level' => 'High Risk',
                'probabilities' => [
                    'Low Risk' => 22.5,
                    'High Risk' => 77.5,
                ],
            ], 200),
        ]);

        $payload = [
            'age' => 34,
            'systolic_bp' => 145,
            'diastolic_bp' => 95,
            'bs' => 12.4,
            'body_temp' => 99.1,
            'bmi' => 31.2,
            'previous_complications' => '1',
            'preexisting_diabetes' => '0',
            'gestational_diabetes' => '1',
            'mental_health' => '0',
            'heart_rate' => 92,
        ];

        $response = $this->followingRedirects()->post('/prediksi', $payload);

        Http::assertSent(function (Request $request) {
            return str_ends_with($request->url(), '/predict')
                && (float) $request['Age'] === 34.0
                && (float) $request['SystolicBP'] === 145.0
                && (float) $request['DiastolicBP'] === 95.0
                && (float) $request['BS'] === 12.4
                && (float) $request['BodyTemp'] === 99.1
                && (float) $request['BMI'] === 31.2
                && (int) $request['Previous Complications'] === 1
                && (int) $request['Preexisting Diabetes'] === 0
                && (int) $request['Gestational Diabetes'] === 1
                && (int) $request['Mental Health'] === 0
                && (float) $request['HeartRate'] === 92.0;
        });

        $response->assertStatus(200);
        $response->assertSee('High Risk');
        $response->assertSee('Risiko Tinggi');
        $response->assertSee('77.50%');
        $response->assertSee('22.50%');
        $response->assertSee('Ya (1)');
        $response->assertSee('bukan diagnosis medis');
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PredictRiskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'age' => ['required', 'numeric', 'min:10', 'max:65'],
            'systolic_bp' => ['required', 'numeric', 'min:50', 'max:250'],
            'diastolic_bp' => ['required', 'numeric', 'min:30', 'max:160', 'lte:systolic_bp'],
            'bs' => ['required', 'numeric', 'min:1', 'max:600'],
            'body_temp' => ['required', 'numeric', 'min:90', 'max:110'],
            'bmi' => ['required', 'numeric', 'min:10', 'max:70'],
            'previous_complications' => ['required', 'in:0,1'],
            'preexisting_diabetes' => ['required', 'in:0,1'],
            'gestational_diabetes' => ['required', 'in:0,1'],
            'mental_health' => ['required', 'in:0,1'],
            'heart_rate' => ['required', 'numeric', 'min:30', 'max:220'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'age' => 'Usia ibu hamil',
            'systolic_bp' => 'Tekanan darah sistolik',
            'diastolic_bp' => 'Tekanan darah diastolik',
            'bs' => 'Kadar gula darah',
            'body_temp' => 'Suhu tubuh',
            'bmi' => 'Indeks Massa Tubuh (BMI)',
            'previous_complications' => 'Riwayat komplikasi sebelumnya',
            'preexisting_diabetes' => 'Diabetes sebelum kehamilan',
            'gestational_diabetes' => 'Diabetes gestasional',
            'mental_health' => 'Riwayat gangguan kesehatan mental',
            'heart_rate' => 'Detak jantung',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'numeric' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
            'in' => 'Pilihan untuk :attribute tidak valid.',
            'diastolic_bp.lte' => 'Tekanan darah diastolik tidak boleh melebihi tekanan darah sistolik.',
        ];
    }
}

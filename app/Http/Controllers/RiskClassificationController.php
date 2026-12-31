<?php

namespace App\Http\Controllers;

use App\Http\Requests\PredictRiskRequest;
use App\Services\PregnancyRiskPredictor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RiskClassificationController extends Controller
{
    public function index(): View
    {
        return view('screening.index');
    }

    public function predict(PredictRiskRequest $request, PregnancyRiskPredictor $predictor): RedirectResponse
    {
        $validated = $request->validated();
        $prediction = $predictor->predict($validated);

        return redirect()
            ->route('screening.result')
            ->with('classification_inputs', $validated)
            ->with('classification_output', $prediction);
    }

    public function result(): View
    {
        return view('screening.result', [
            'inputs' => session('classification_inputs'),
            'output' => session('classification_output'),
        ]);
    }
}
